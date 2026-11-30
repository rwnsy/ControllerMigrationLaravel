<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // ---- Pembatasan akses untuk guest (P9 §3.1.3) ----

    public function test_guest_diarahkan_ke_login_pada_semua_halaman_terlindungi()
    {
        $buku = Buku::factory()->create();

        foreach (['/home', '/buku', '/buku/create', '/buku/search', "/buku/{$buku->id}/edit", '/users', '/users/create'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }

        $this->post('/buku', ['judul' => 'x'])->assertRedirect('/login');
        $this->put("/buku/{$buku->id}", [])->assertRedirect('/login');
        $this->delete("/buku/{$buku->id}")->assertRedirect('/login');
        $this->post('/users', [])->assertRedirect('/login');

        $this->assertDatabaseHas('books', ['id' => $buku->id]);
    }

    public function test_halaman_welcome_dan_posts_tetap_terbuka()
    {
        $this->get('/')->assertOk();
        $this->get('/posts')->assertOk();
    }

    // ---- Halaman login ----

    public function test_halaman_login_tampil_dengan_remember_me_tanpa_lupa_password_dan_register()
    {
        $this->get('/login')->assertOk()
            ->assertSee('Ingat Saya')
            ->assertSee('name="remember"', false)
            ->assertSee('Masuk')
            ->assertDontSee('Forgot')
            ->assertDontSee('Lupa')
            ->assertDontSee('Register');
    }

    public function test_login_berhasil_diarahkan_ke_home_dan_dashboard_tampil()
    {
        $user = User::factory()->create(['email' => 'a@b.test', 'password' => Hash::make('rahasia1'), 'level' => 'user']);

        $this->post('/login', ['email' => 'a@b.test', 'password' => 'rahasia1'])
            ->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);

        $this->get('/home')->assertOk()
            ->assertSee($user->name)
            ->assertSee('user');
    }

    public function test_login_gagal_menampilkan_error_dan_tetap_guest()
    {
        User::factory()->create(['email' => 'a@b.test', 'password' => Hash::make('rahasia1')]);

        $this->from('/login')->post('/login', ['email' => 'a@b.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->from('/login')->post('/login', ['email' => '', 'password' => ''])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_sudah_login_tidak_bisa_membuka_halaman_login()
    {
        $this->actingAs(User::factory()->create());

        $this->get('/login')->assertRedirect('/home');
    }

    public function test_logout_mengakhiri_sesi()
    {
        $this->actingAs(User::factory()->create());

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/home')->assertRedirect('/login');
    }

    public function test_remember_me_membuat_cookie_remember()
    {
        User::factory()->create(['email' => 'a@b.test', 'password' => Hash::make('rahasia1')]);

        $res = $this->post('/login', ['email' => 'a@b.test', 'password' => 'rahasia1', 'remember' => 'on']);

        $res->assertRedirect('/home');
        $cookies = collect($res->headers->getCookies())->map->getName()->implode(',');
        $this->assertStringContainsString('remember_web_', $cookies);
    }

    // ---- Fitur bawaan yang dinonaktifkan (P9 §3.1.4) ----

    public function test_register_dan_reset_password_nonaktif()
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['name' => 'x', 'email' => 'x@x.test', 'password' => 'password', 'password_confirmation' => 'password'])->assertNotFound();
        $this->get('/password/reset')->assertNotFound();
        $this->get('/password/reset/token123')->assertNotFound();
        $this->post('/password/email', ['email' => 'x@x.test'])->assertNotFound();
        $this->post('/password/reset', [])->assertNotFound();

        $this->assertSame(0, User::count());
    }

    // ---- Seeder akun (D-05) ----

    public function test_user_seeder_membuat_admin_dan_user_yang_bisa_login()
    {
        $this->seed(UserSeeder::class);
        $this->seed(UserSeeder::class); // idempoten

        $this->assertSame(2, User::count());
        $this->assertSame('admin', User::where('email', 'admin@example.test')->value('level'));
        $this->assertSame('user', User::where('email', 'user@example.test')->value('level'));

        $this->post('/login', ['email' => 'admin@example.test', 'password' => env('SEED_ADMIN_PASSWORD', 'password')])
            ->assertRedirect('/home');
        $this->assertAuthenticated();
        $this->assertNotSame('password', User::where('email', 'admin@example.test')->value('password'));
    }

    public function test_level_default_user()
    {
        $user = User::factory()->create();

        $this->assertSame('user', $user->fresh()->level);
    }
}
