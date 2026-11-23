<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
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

    // ---- Relasi One-to-Many Buku & Post (P12 §3.1.1 & §3.2.2) ----

    public function test_relasi_one_to_many_buku_photos_dan_post_buku()
    {
        $buku = Buku::factory()->create(['judul' => 'Bumi Manusia']);
        $p1 = Post::create(['buku_id' => $buku->id, 'title' => 'Sampul Depan', 'description' => 'Edisi 1', 'picture' => 'posts_image/a.jpg']);
        $p2 = Post::create(['buku_id' => $buku->id, 'title' => 'Sampul Belakang', 'description' => 'Edisi 1', 'picture' => 'posts_image/b.jpg']);

        $this->assertCount(2, $buku->photos);
        $this->assertSame('Bumi Manusia', $p1->buku->judul);
        $this->assertSame($buku->id, $p2->buku->id);
    }

    // ---- Hak akses route Gallery (P12 Kode 3.9) ----

    public function test_guest_diarahkan_ke_login_pada_route_gallery()
    {
        $this->get('/gallery')->assertRedirect('/login');
        $this->get('/gallery/create')->assertRedirect('/login');
        $this->post('/gallery', [])->assertRedirect('/login');
    }

    public function test_user_biasa_boleh_melihat_gallery_index_tetapi_ditolak_403_untuk_crud_gallery()
    {
        Storage::fake('public');
        $buku = Buku::factory()->create(['judul' => 'Laskar Pelangi']);
        $post = Post::create([
            'buku_id' => $buku->id,
            'title' => 'Foto Uji',
            'description' => 'Ket',
            'picture' => 'posts_image/uji.jpg',
        ]);

        $this->actingAs($this->biasa());

        $this->get('/gallery')->assertOk()
            ->assertSee('Foto Uji')
            ->assertSee('Laskar Pelangi')
            ->assertDontSee('+ Tambah Foto');

        $this->get('/gallery/create')->assertForbidden();
        $this->post('/gallery', [
            'buku_id' => $buku->id,
            'title' => 'Baru',
            'picture' => UploadedFile::fake()->image('x.jpg'),
        ])->assertForbidden();
        $this->get("/gallery/{$post->id}/edit")->assertForbidden();
        $this->put("/gallery/{$post->id}", ['buku_id' => $buku->id, 'title' => 'Ubah'])->assertForbidden();
        $this->delete("/gallery/{$post->id}")->assertForbidden();

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Foto Uji']);
    }

    // ---- Index, Lightbox2, & Filter picture tidak kosong (P12 §3.1.2, §3.1.3, §3.1.6) ----

    public function test_index_hanya_menampilkan_post_dengan_picture_dan_memuat_lightbox2()
    {
        $buku = Buku::factory()->create(['judul' => 'Clean Code']);
        Post::create(['buku_id' => $buku->id, 'title' => 'Dengan Gambar', 'picture' => 'posts_image/ok.jpg']);
        Post::create(['buku_id' => $buku->id, 'title' => 'Tanpa Gambar Null', 'picture' => null]);
        Post::create(['buku_id' => $buku->id, 'title' => 'Tanpa Gambar Kosong', 'picture' => '']);

        $this->actingAs($this->admin());

        $res = $this->get('/gallery')->assertOk();
        $this->assertCount(1, $res->viewData('galleries'));
        $res->assertSee('Dengan Gambar')
            ->assertDontSee('Tanpa Gambar Null')
            ->assertDontSee('Tanpa Gambar Kosong')
            ->assertSee('data-lightbox="gallery"', false)
            ->assertSee('data-title="Dengan Gambar - Buku: Clean Code"', false)
            ->assertSee('dist/css/lightbox.min.css', false)
            ->assertSee('dist/js/lightbox-plus-jquery.min.js', false);
    }

    public function test_index_kosong_menampilkan_pesan_belum_ada_foto()
    {
        $this->actingAs($this->biasa());

        $this->get('/gallery')->assertOk()
            ->assertSee('Belum Ada Foto di Galeri');
    }

    // ---- Upload / Store (P12 §3.1.5) ----

    public function test_admin_mengunggah_foto_galeri_menyimpan_di_posts_image()
    {
        Storage::fake('public');
        $buku = Buku::factory()->create(['judul' => 'Supernova']);
        $file = UploadedFile::fake()->image('galeri1.jpg', 400, 300);

        $this->actingAs($this->admin());

        $this->get('/gallery/create')->assertOk()->assertSee('Supernova');

        $this->post('/gallery', [
            'buku_id' => $buku->id,
            'title' => 'Ilustrasi Bab 1',
            'description' => 'Halaman pembuka',
            'picture' => $file,
        ])->assertRedirect(route('gallery.index'))
          ->assertSessionHas('success', 'Foto galeri berhasil ditambahkan.');

        $post = Post::first();
        $this->assertNotNull($post);
        $this->assertSame($buku->id, $post->buku_id);
        $this->assertSame('Ilustrasi Bab 1', $post->title);
        $this->assertStringStartsWith('posts_image/', $post->picture);
        Storage::disk('public')->assertExists($post->picture);
    }

    public function test_validasi_store_gallery_menolak_input_tidak_valid()
    {
        Storage::fake('public');
        $buku = Buku::factory()->create();
        $this->actingAs($this->admin());

        // Kosong
        $this->post('/gallery', [])->assertSessionHasErrors(['buku_id', 'title', 'picture']);

        // buku_id tidak ada di tabel books
        $this->post('/gallery', [
            'buku_id' => 99999,
            'title' => 'Judul',
            'picture' => UploadedFile::fake()->image('a.jpg'),
        ])->assertSessionHasErrors('buku_id');

        // File bukan gambar
        $this->post('/gallery', [
            'buku_id' => $buku->id,
            'title' => 'Judul',
            'picture' => UploadedFile::fake()->create('doc.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('picture');

        // Ukuran > 2MB
        $this->post('/gallery', [
            'buku_id' => $buku->id,
            'title' => 'Judul',
            'picture' => UploadedFile::fake()->image('besar.jpg')->size(2500),
        ])->assertSessionHasErrors('picture');

        $this->assertSame(0, Post::count());
    }

    // ---- Edit, Update, & Delete (P12 §3.1.8) ----

    public function test_admin_update_mengganti_file_gambar_menghapus_file_lama()
    {
        Storage::fake('public');
        $buku1 = Buku::factory()->create(['judul' => 'Buku Satu']);
        $buku2 = Buku::factory()->create(['judul' => 'Buku Dua']);
        $pathLama = UploadedFile::fake()->image('lama.jpg')->store('posts_image', 'public');

        $post = Post::create([
            'buku_id' => $buku1->id,
            'title' => 'Judul Lama',
            'description' => 'Deskripsi Lama',
            'picture' => $pathLama,
        ]);

        $this->actingAs($this->admin());

        $this->get("/gallery/{$post->id}/edit")->assertOk()
            ->assertSee('Judul Lama')
            ->assertSee('storage/' . $pathLama, false);

        $fileBaru = UploadedFile::fake()->image('baru.webp');
        $this->put("/gallery/{$post->id}", [
            'buku_id' => $buku2->id,
            'title' => 'Judul Baru',
            'description' => 'Deskripsi Baru',
            'picture' => $fileBaru,
        ])->assertRedirect(route('gallery.index'))
          ->assertSessionHas('success', 'Foto galeri berhasil diperbarui.');

        $post->refresh();
        $this->assertSame($buku2->id, $post->buku_id);
        $this->assertSame('Judul Baru', $post->title);
        $this->assertNotSame($pathLama, $post->picture);
        Storage::disk('public')->assertMissing($pathLama);
        Storage::disk('public')->assertExists($post->picture);
    }

    public function test_admin_update_tanpa_file_baru_mempertahankan_gambar_lama()
    {
        Storage::fake('public');
        $buku = Buku::factory()->create();
        $pathLama = UploadedFile::fake()->image('tetap.png')->store('posts_image', 'public');

        $post = Post::create([
            'buku_id' => $buku->id,
            'title' => 'Judul Awal',
            'description' => 'Ket',
            'picture' => $pathLama,
        ]);

        $this->actingAs($this->admin());

        $this->put("/gallery/{$post->id}", [
            'buku_id' => $buku->id,
            'title' => 'Judul Diubah Tanpa Ganti Foto',
            'description' => 'Ket baru',
        ])->assertRedirect(route('gallery.index'));

        $post->refresh();
        $this->assertSame('Judul Diubah Tanpa Ganti Foto', $post->title);
        $this->assertSame($pathLama, $post->picture);
        Storage::disk('public')->assertExists($pathLama);
    }

    public function test_admin_destroy_menghapus_record_dan_file_gambar_dari_storage()
    {
        Storage::fake('public');
        $buku = Buku::factory()->create();
        $path = UploadedFile::fake()->image('hapus.jpg')->store('posts_image', 'public');
        $post = Post::create(['buku_id' => $buku->id, 'title' => 'Hapus', 'picture' => $path]);

        $this->actingAs($this->admin());

        $this->delete("/gallery/{$post->id}")
            ->assertRedirect(route('gallery.index'))
            ->assertSessionHas('success', 'Foto galeri berhasil dihapus.');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_hapus_buku_menghapus_foto_galeri_secara_cascade_dan_file_fisiknya()
    {
        Storage::fake('public');
        $buku = Buku::factory()->create();
        $pathFoto = UploadedFile::fake()->image('cascade.jpg')->store('posts_image', 'public');
        $post = Post::create(['buku_id' => $buku->id, 'title' => 'Foto Buku', 'picture' => $pathFoto]);

        $this->actingAs($this->admin());

        $this->delete("/buku/{$buku->id}")->assertRedirect('/buku');

        $this->assertDatabaseMissing('books', ['id' => $buku->id]);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($pathFoto);
    }
}
