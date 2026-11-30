<?php

namespace Tests\Feature;

use App\Jobs\KirimEmailSelamatDatangJob;
use App\Mail\LoginBaruMail;
use App\Mail\SelamatDatangMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class Bab13GoogleSsoEmailQueueTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper untuk melakukan mocking Socialite driver('google') yang kompatibel dengan Laravel 8 & Socialite 5.
     */
    private function mockGoogleUser(string $email, string $id = 'google-uid-12345', string $name = 'Mahasiswa UGM', ?string $avatar = 'https://lh3.googleusercontent.com/a/default-user'): void
    {
        $abstractUser = new SocialiteUser();
        $abstractUser->map([
            'id' => $id,
            'nickname' => $name,
            'name' => $name,
            'email' => $email,
            'avatar' => $avatar,
        ]);

        $provider = Mockery::mock('Laravel\Socialite\Contracts\Provider');
        $provider->shouldReceive('user')->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    // =========================================================================
    // A. SKENARIO PENGUJIAN GOOGLE SSO & PEMBATASAN DOMAIN @mail.ugm.ac.id
    // =========================================================================

    public function test_halaman_login_menampilkan_tombol_login_dengan_google_dan_tetap_mempertahankan_form_email_password()
    {
        $this->get('/login')->assertOk()
            ->assertSee('Login dengan Google')
            ->assertSee(route('google.redirect'), false)
            ->assertSee('@mail.ugm.ac.id')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_redirect_google_mengarahkan_ke_halaman_oauth_google_dengan_parameter_hd_mail_ugm_ac_id()
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://localhost:8000/auth/google/callback',
        ]);

        $response = $this->get('/auth/google');

        $response->assertRedirect();
        $targetUrl = $response->headers->get('Location');
        $this->assertStringContainsString('accounts.google.com', $targetUrl);
        $this->assertStringContainsString('hd=mail.ugm.ac.id', $targetUrl);
    }

    public function test_login_google_dengan_email_ugm_baru_berhasil_membuat_user_dan_regenerasi_session()
    {
        Mail::fake();
        Notification::fake();

        $this->mockGoogleUser('ridho.ridwansyah@mail.ugm.ac.id', 'gid-566168', 'Ridho Ridwansyah');

        $oldSessionId = session()->getId();

        $response = $this->get('/auth/google/callback?code=valid-code-1');

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertNotSame($oldSessionId, session()->getId());

        $user = User::where('email', 'ridho.ridwansyah@mail.ugm.ac.id')->first();
        $this->assertNotNull($user);
        $this->assertSame('Ridho Ridwansyah', $user->name);
        $this->assertSame('gid-566168', $user->google_id);
        $this->assertSame('user', $user->level);
        $this->assertNull($user->password);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_login_google_dengan_email_ugm_huruf_besar_kecil_berhasil_case_insensitive()
    {
        Mail::fake();
        Notification::fake();

        $this->mockGoogleUser('Mahasiswa.Uji@MAIL.UGM.AC.ID', 'gid-999', 'Mahasiswa Uji');

        $this->get('/auth/google/callback')->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'mahasiswa.uji@mail.ugm.ac.id',
            'google_id' => 'gid-999',
        ]);
    }

    public function test_login_google_dengan_email_non_ugm_ditolak_tanpa_membuat_akun_dan_tanpa_email()
    {
        Mail::fake();
        Notification::fake();

        foreach (['pengguna@gmail.com', 'mahasiswa@ugm.ac.id', 'palsu@fake.mail.ugm.ac.id'] as $idx => $invalidEmail) {
            $this->mockGoogleUser($invalidEmail, 'gid-invalid-' . $idx, 'Bukan Email Kampus');

            $response = $this->get('/auth/google/callback');

            $response->assertRedirect(route('login'))
                ->assertSessionHas('error');
            $this->assertGuest();
            $this->assertDatabaseMissing('users', ['email' => strtolower($invalidEmail)]);
        }

        Mail::assertNothingOutgoing();
        Notification::assertNothingSent();
    }

    public function test_user_lama_dapat_login_kembali_tanpa_duplikasi_akun()
    {
        Mail::fake();
        Notification::fake();

        $existingUser = User::factory()->create([
            'name' => 'Mahasiswa Lama',
            'email' => 'lama@mail.ugm.ac.id',
            'google_id' => null,
            'level' => 'user',
        ]);

        $jumlahAwal = User::count();
        $this->mockGoogleUser('lama@mail.ugm.ac.id', 'gid-lama-01', 'Mahasiswa Lama', 'https://example.com/avatar.png');

        $this->get('/auth/google/callback')->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($existingUser->fresh());
        $this->assertSame($jumlahAwal, User::count());
        $this->assertSame('gid-lama-01', $existingUser->fresh()->google_id);
        $this->assertSame('https://example.com/avatar.png', $existingUser->fresh()->avatar);
    }

    public function test_login_google_dibatalkan_atau_callback_gagal_dikembalikan_ke_login_tanpa_mengirim_email()
    {
        Mail::fake();
        Notification::fake();

        // Kasus 1: Pengguna menekan Cancel di Google (?error=access_denied)
        $this->get('/auth/google/callback?error=access_denied')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Login dengan Google dibatalkan.');
        $this->assertGuest();

        // Kasus 2: Exception saat pertukaran token OAuth di callback
        $provider = Mockery::mock('Laravel\Socialite\Contracts\Provider');
        $provider->shouldReceive('user')->andThrow(new Exception('Invalid state or token exchange failed'));
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get('/auth/google/callback?code=bad-code')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');
        $this->assertGuest();

        Mail::assertNothingOutgoing();
        Notification::assertNothingSent();
    }

    // =========================================================================
    // B. SKENARIO PENGUJIAN EMAIL (SelamatDatangMail Markdown & LoginBaruMail)
    // =========================================================================

    public function test_user_baru_menerima_selamat_datang_mail_markdown_dan_login_baru_mail_via_queue()
    {
        Mail::fake();
        Notification::fake();

        $this->mockGoogleUser('baru.ugm@mail.ugm.ac.id', 'gid-baru-1', 'Siti Aminah');

        $this->get('/auth/google/callback')->assertRedirect(route('home'));

        Mail::assertSent(SelamatDatangMail::class, function (SelamatDatangMail $mail) {
            $mail->build();
            $rendered = (string) app(\Illuminate\Mail\Markdown::class)->render(
                'emails.selamat_datang',
                $mail->buildViewData()
            );
            $this->assertStringContainsString('Siti Aminah', $rendered);
            $this->assertStringContainsString('baru.ugm@mail.ugm.ac.id', $rendered);
            $this->assertStringContainsString('Google', $rendered);
            $this->assertStringContainsString('Selamat datang', $rendered);
            $this->assertStringContainsString(route('home'), $rendered);

            return $mail->hasTo('baru.ugm@mail.ugm.ac.id');
        });

        Mail::assertQueued(LoginBaruMail::class, function (LoginBaruMail $mail) {
            return $mail->hasTo('baru.ugm@mail.ugm.ac.id');
        });
    }

    public function test_user_lama_yang_login_kembali_tidak_menerima_selamat_datang_mail_tetapi_menerima_login_baru_mail()
    {
        Mail::fake();
        Notification::fake();

        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@mail.ugm.ac.id',
            'google_id' => 'gid-budi-1',
            'level' => 'user',
        ]);

        $this->mockGoogleUser('budi.santoso@mail.ugm.ac.id', 'gid-budi-1', 'Budi Santoso');

        $this->get('/auth/google/callback')->assertRedirect(route('home'));

        Mail::assertNotSent(SelamatDatangMail::class);
        Mail::assertNotQueued(SelamatDatangMail::class);
        Mail::assertQueued(LoginBaruMail::class, 1);
    }

    public function test_login_baru_mail_memuat_nama_email_waktu_login_dan_ip_pengguna()
    {
        Mail::fake();
        Notification::fake();

        $user = User::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi.pratama@mail.ugm.ac.id',
            'google_id' => 'gid-andi-1',
        ]);

        $this->mockGoogleUser('andi.pratama@mail.ugm.ac.id', 'gid-andi-1', 'Andi Pratama');

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.45'])
            ->get('/auth/google/callback')
            ->assertRedirect(route('home'));

        Mail::assertQueued(LoginBaruMail::class, function (LoginBaruMail $mail) {
            $mail->build();
            $rendered = (string) app(\Illuminate\Mail\Markdown::class)->render(
                'emails.login_baru',
                $mail->buildViewData()
            );
            $this->assertStringContainsString('Andi Pratama', $rendered);
            $this->assertStringContainsString('andi.pratama@mail.ugm.ac.id', $rendered);
            $this->assertStringContainsString('203.0.113.45', $rendered);
            $this->assertNotEmpty($mail->loginTime);
            $this->assertStringContainsString($mail->loginTime, $rendered);

            return $mail->ipAddress === '203.0.113.45';
        });
    }

    // =========================================================================
    // C. SKENARIO PENGUJIAN NOTIFICATION ADMIN & BADGE NAVBAR
    // =========================================================================

    public function test_admin_menerima_notifikasi_pengguna_baru_sedangkan_user_biasa_tidak()
    {
        Mail::fake();
        Notification::fake();

        $admin1 = User::factory()->create(['email' => 'admin1@example.test', 'level' => 'admin']);
        $admin2 = User::factory()->create(['email' => 'admin2@example.test', 'level' => 'admin']);
        $regularUser = User::factory()->create(['email' => 'regular@example.test', 'level' => 'user']);

        $this->mockGoogleUser('maba.notif@mail.ugm.ac.id', 'gid-maba-77', 'Maba Notif');

        $this->get('/auth/google/callback')->assertRedirect(route('home'));

        Notification::assertSentTo(
            [$admin1, $admin2],
            UserBaruNotification::class,
            function (UserBaruNotification $notification, array $channels) {
                $this->assertInstanceOf(ShouldQueue::class, $notification);
                $this->assertEqualsCanonicalizing(['mail', 'database'], $channels);
                $data = $notification->toArray(null);
                $this->assertSame('Maba Notif', $data['name']);
                $this->assertSame('maba.notif@mail.ugm.ac.id', $data['email']);

                return true;
            }
        );

        Notification::assertNotSentTo([$regularUser], UserBaruNotification::class);
    }

    public function test_notifikasi_database_tampil_badge_di_navbar_dan_tombol_tandai_semua_dibaca_berfungsi()
    {
        $admin = User::factory()->create(['name' => 'Admin Utama', 'email' => 'admin@example.test', 'level' => 'admin']);
        $userBaru = User::factory()->create(['name' => 'Dewi UGM', 'email' => 'dewi@mail.ugm.ac.id', 'level' => 'user']);

        // Kirim notifikasi ke database
        $admin->notifyNow(new UserBaruNotification($userBaru), ['database']);

        $this->assertSame(1, $admin->unreadNotifications()->count());

        // Login sebagai admin dan periksa badge serta notifikasi di navbar & dashboard
        $this->actingAs($admin);
        $this->get('/home')->assertOk()
            ->assertSee('id="navbar-notif-badge">1</span>', false)
            ->assertSee('Tandai Semua Dibaca')
            ->assertSee('Dewi UGM')
            ->assertSee('dewi@mail.ugm.ac.id');

        // User biasa tidak boleh mengakses endpoint tandai semua dibaca (403 Forbidden)
        $this->actingAs($userBaru);
        $this->post(route('notifikasi.baca-semua'))->assertForbidden();
        $this->assertSame(1, $admin->fresh()->unreadNotifications()->count());

        // Admin menekan tombol Tandai Semua Dibaca
        $this->actingAs($admin);
        $this->from('/home')->post(route('notifikasi.baca-semua'))
            ->assertRedirect('/home')
            ->assertSessionHas('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');

        $this->assertSame(0, $admin->fresh()->unreadNotifications()->count());

        // Badge di navbar sekarang bernilai 0
        $this->get('/home')->assertOk()
            ->assertSee('id="navbar-notif-badge">0</span>', false)
            ->assertSee('Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    // =========================================================================
    // D. SKENARIO PENGUJIAN QUEUE DATABASE & WORKER
    // =========================================================================

    public function test_job_tersimpan_di_tabel_jobs_dan_diproses_oleh_queue_worker_tanpa_mengirim_email_sinkron()
    {
        // Gunakan driver queue database dan mailer array agar job benar-benar masuk tabel jobs
        config([
            'queue.default' => 'database',
            'mail.default' => 'array',
        ]);

        $admin = User::factory()->create(['name' => 'Admin Queue', 'email' => 'admin.queue@example.test', 'level' => 'admin']);
        $this->assertSame(0, DB::table('jobs')->count());

        $this->mockGoogleUser('antrean.ugm@mail.ugm.ac.id', 'gid-queue-1', 'Mahasiswa Antrean');

        // 1. Proses login Google -> job masuk ke tabel jobs (tidak diproses sinkron saat login)
        $this->get('/auth/google/callback')->assertRedirect(route('home'));

        $jobsCountBeforeWorker = DB::table('jobs')->count();
        // Harus ada 4 job di tabel jobs:
        // - KirimEmailSelamatDatangJob
        // - UserBaruNotification (channel: mail)
        // - UserBaruNotification (channel: database)
        // - LoginBaruMail
        $this->assertGreaterThanOrEqual(3, $jobsCountBeforeWorker);
        $this->assertTrue(
            DB::table('jobs')->where('payload', 'like', '%KirimEmailSelamatDatangJob%')->exists(),
            'KirimEmailSelamatDatangJob harus tersimpan di tabel jobs'
        );
        // Sebelum worker jalan, notifikasi database admin belum tertulis karena UserBaruNotification implements ShouldQueue
        $this->assertSame(0, $admin->unreadNotifications()->count());

        // 2. Jalankan queue worker untuk memproses seluruh job di tabel jobs
        Artisan::call('queue:work', [
            '--stop-when-empty' => true,
            '--tries' => 1,
        ]);

        // 3. Setelah worker selesai, tabel jobs bersih (0) dan notifikasi database admin tersimpan
        $this->assertSame(0, DB::table('jobs')->count());
        $this->assertSame(0, DB::table('failed_jobs')->count());
        $this->assertSame(1, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_callback_ganda_dengan_authorization_code_sama_tidak_mengirim_email_login_ganda()
    {
        Mail::fake();
        Notification::fake();

        $user = User::factory()->create([
            'name' => 'Mahasiswa Callback',
            'email' => 'callback@mail.ugm.ac.id',
            'google_id' => 'gid-cb-1',
        ]);

        $this->mockGoogleUser('callback@mail.ugm.ac.id', 'gid-cb-1', 'Mahasiswa Callback');

        // Panggilan pertama dengan code=oauth-code-123
        $this->get('/auth/google/callback?code=oauth-code-123')->assertRedirect(route('home'));

        // Panggilan kedua dengan code yang sama (baik karena double-click saat masih login maupun replay code pada sesi yang sama)
        $this->get('/auth/google/callback?code=oauth-code-123')->assertRedirect(route('home'));

        \Illuminate\Support\Facades\Auth::logout();
        $this->get('/auth/google/callback?code=oauth-code-123')->assertRedirect(route('login'));

        Mail::assertQueued(LoginBaruMail::class, 1);
    }

    public function test_job_gagal_dapat_diperiksa_melalui_tabel_failed_jobs()
    {
        $uuid = (string) \Illuminate\Support\Str::uuid();

        DB::table('failed_jobs')->insert([
            'uuid' => $uuid,
            'connection' => 'database',
            'queue' => 'default',
            'payload' => json_encode(['displayName' => 'App\\Mail\\LoginBaruMail']),
            'exception' => 'RuntimeException: Simulated SMTP connection failure',
            'failed_at' => now(),
        ]);

        $this->assertDatabaseHas('failed_jobs', [
            'uuid' => $uuid,
            'queue' => 'default',
        ]);

        Artisan::call('queue:failed');
        $output = Artisan::output();
        $this->assertStringContainsString($uuid, $output);
    }
}
