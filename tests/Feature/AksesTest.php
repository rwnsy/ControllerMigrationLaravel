<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Matriks hak akses admin/user (P10 Tabel 3.1) dan CRUD users.
 */
class AksesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['level' => 'admin']);
    }

    private function biasa(): User
    {
        return User::factory()->create(['level' => 'user']);
    }

    private function dataUser(array $override = []): array
    {
        return array_merge([
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.test',
            'password' => 'rahasia1',
            'level' => 'user',
        ], $override);
    }

    // ---- Matriks akses ----

    public function test_admin_dapat_mengakses_buku_dan_users()
    {
        $this->actingAs($this->admin());

        $this->get('/home')->assertOk();
        $this->get('/buku')->assertOk();
        $this->get('/buku/create')->assertOk();
        $this->get('/buku/search')->assertOk();
        $this->get('/users')->assertOk();
        $this->get('/users/create')->assertOk();
    }

    public function test_user_biasa_dapat_mengakses_buku_tetapi_tidak_users()
    {
        $this->actingAs($this->biasa());

        $this->get('/home')->assertOk();
        $this->get('/buku')->assertOk();
        $this->get('/buku/create')->assertOk();
        $this->get('/buku/search')->assertOk();

        $this->get('/users')->assertForbidden();
        $this->get('/users/create')->assertForbidden();
    }

    public function test_user_biasa_ditolak_403_untuk_semua_aksi_users_dan_data_tidak_berubah()
    {
        $target = User::factory()->create(['name' => 'Target', 'level' => 'user']);
        $me = $this->biasa();
        $this->actingAs($me);
        $jumlahAwal = User::count();

        $this->post('/users', $this->dataUser())->assertForbidden();
        $this->get("/users/{$target->id}/edit")->assertForbidden();
        $this->put("/users/{$target->id}", $this->dataUser(['email' => $target->email, 'level' => 'admin']))->assertForbidden();
        $this->delete("/users/{$target->id}")->assertForbidden();

        $this->assertSame($jumlahAwal, User::count());
        $this->assertSame('Target', $target->fresh()->name);
        $this->assertSame('user', $target->fresh()->level);
    }

    public function test_user_biasa_tidak_bisa_menaikkan_levelnya_sendiri()
    {
        $me = $this->biasa();
        $this->actingAs($me);

        $this->put("/users/{$me->id}", $this->dataUser(['email' => $me->email, 'level' => 'admin']))->assertForbidden();

        $this->assertSame('user', $me->fresh()->level);
    }

    public function test_pesan_403_dari_middleware_admin()
    {
        $this->actingAs($this->biasa());

        $this->get('/users')->assertForbidden()->assertSee('Anda tidak memiliki akses.');
    }

    public function test_middleware_admin_menolak_guest_dan_user_biasa_menerima_admin()
    {
        Route::middleware('admin')->get('/_uji-admin', fn () => 'ok');

        $this->get('/_uji-admin')->assertForbidden(); // tanpa login: tidak error 500

        $this->actingAs($this->biasa())->get('/_uji-admin')->assertForbidden();
        $this->actingAs($this->admin())->get('/_uji-admin')->assertOk()->assertSee('ok');
    }

    public function test_level_selain_admin_ditolak_oleh_middleware()
    {
        $aneh = User::factory()->create(['level' => 'Admin ']); // bukan persis 'admin'
        $this->actingAs($aneh)->get('/users')->assertForbidden();
    }

    public function test_user_biasa_boleh_crud_buku()
    {
        $this->actingAs($this->biasa());

        $this->post('/buku', ['judul' => 'T', 'penulis' => 'P', 'harga' => 1000, 'tgl_terbit' => '2020-01-01'])
            ->assertRedirect('/buku');
        $buku = Buku::first();
        $this->put("/buku/{$buku->id}", ['judul' => 'T2', 'penulis' => 'P', 'harga' => 1000, 'tgl_terbit' => '2020-01-01'])
            ->assertRedirect('/buku');
        $this->delete("/buku/{$buku->id}")->assertRedirect('/buku');
        $this->assertSame(0, Buku::count());
    }

    // ---- Navbar (P10 §3.3) ----

    public function test_menu_manajemen_user_hanya_tampil_untuk_admin()
    {
        $this->actingAs($this->admin());
        $this->get('/home')->assertSee('Manajemen User');
        $this->get('/buku')->assertSee('Manajemen User')->assertSee(route('users.index'), false);

        $this->actingAs($this->biasa());
        $this->get('/home')->assertDontSee('Manajemen User');
        $this->get('/buku')->assertDontSee('Manajemen User')->assertDontSee(route('users.index'), false);
    }

    public function test_navbar_guest_menampilkan_login_dan_user_menampilkan_logout()
    {
        $this->get('/login')->assertSee('Login')->assertDontSee('Logout');

        $this->actingAs($this->biasa());
        $this->get('/home')->assertSee('Logout')->assertSee('Dashboard');
    }

    // ---- CRUD users oleh admin (P10 §3.1.2) ----

    public function test_admin_menambah_user_dengan_password_ter_hash_dan_flash()
    {
        $this->actingAs($this->admin());

        $this->post('/users', $this->dataUser(['level' => 'admin']))
            ->assertRedirect('/users')
            ->assertSessionHas('success', 'Pengguna baru berhasil ditambahkan.');

        $baru = User::where('email', 'baru@example.test')->first();
        $this->assertSame('admin', $baru->level);
        $this->assertNotSame('rahasia1', $baru->password);
        $this->assertTrue(Hash::check('rahasia1', $baru->password));
    }

    public function test_validasi_tambah_user()
    {
        $this->actingAs($this->admin());
        User::factory()->create(['email' => 'ada@example.test']);

        $this->post('/users', [])->assertSessionHasErrors([
            'name' => 'Nama pengguna wajib diisi.',
            'email' => 'Email wajib diisi.',
            'password' => 'Password wajib diisi.',
            'level' => 'Level pengguna wajib dipilih.',
        ]);
        $this->post('/users', $this->dataUser(['email' => 'bukan-email']))
            ->assertSessionHasErrors(['email' => 'Format email tidak valid.']);
        $this->post('/users', $this->dataUser(['email' => 'ada@example.test']))
            ->assertSessionHasErrors(['email' => 'Email sudah terdaftar.']);
        $this->post('/users', $this->dataUser(['password' => '123']))
            ->assertSessionHasErrors(['password' => 'Password minimal 6 karakter.']);
        $this->post('/users', $this->dataUser(['level' => 'superadmin']))
            ->assertSessionHasErrors(['level' => 'Level pengguna harus admin atau user.']);

        $this->assertSame(2, User::count()); // admin + 'ada'
    }

    public function test_admin_edit_dan_update_tanpa_password_mempertahankan_hash()
    {
        $this->actingAs($this->admin());
        $user = User::factory()->create(['password' => Hash::make('lama123'), 'level' => 'user']);
        $hashLama = $user->password;

        $this->get("/users/{$user->id}/edit")->assertOk()->assertSee($user->email);

        $this->put("/users/{$user->id}", ['name' => 'Nama Baru', 'email' => $user->email, 'password' => '', 'level' => 'admin'])
            ->assertRedirect('/users')
            ->assertSessionHas('success', 'Data pengguna berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('admin', $user->level);
        $this->assertSame($hashLama, $user->password);
    }

    public function test_admin_update_dengan_password_baru_dan_validasi_email_unik()
    {
        $this->actingAs($this->admin());
        $user = User::factory()->create(['password' => Hash::make('lama123')]);
        $lain = User::factory()->create(['email' => 'lain@example.test']);

        $this->put("/users/{$user->id}", ['name' => 'N', 'email' => $user->email, 'password' => 'baru1234', 'level' => 'user'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('baru1234', $user->fresh()->password));

        $this->put("/users/{$user->id}", ['name' => 'N', 'email' => 'lain@example.test', 'level' => 'user'])
            ->assertSessionHasErrors(['email' => 'Email sudah digunakan pengguna lain.']);
        $this->assertNotSame('lain@example.test', $user->fresh()->email);
    }

    public function test_admin_menghapus_user_lain_tetapi_tidak_dirinya_sendiri()
    {
        $admin = $this->admin();
        $this->actingAs($admin);
        $lain = User::factory()->create();

        $this->delete("/users/{$lain->id}")
            ->assertRedirect('/users')
            ->assertSessionHas('success', 'Pengguna berhasil dihapus.');
        $this->assertDatabaseMissing('users', ['id' => $lain->id]);

        $this->delete("/users/{$admin->id}")
            ->assertRedirect('/users')
            ->assertSessionHas('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_users_index_paginate_10_urut_id_menurun_dan_id_tidak_ada_404()
    {
        $admin = $this->admin();
        User::factory()->count(14)->create();
        $this->actingAs($admin);

        $res = $this->get('/users')->assertOk();
        $this->assertCount(10, $res->viewData('users'));
        $this->assertSame(User::max('id'), $res->viewData('users')->first()->id);
        $this->assertCount(5, $this->get('/users?page=2')->viewData('users'));

        $this->get('/users/99999/edit')->assertNotFound();
        $this->delete('/users/99999')->assertNotFound();
    }

    public function test_pesan_flash_error_ditampilkan_di_layout()
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        $this->followingRedirects()->delete("/users/{$admin->id}")
            ->assertSee('Anda tidak dapat menghapus akun Anda sendiri');
    }
}
