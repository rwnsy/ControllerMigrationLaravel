<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Post;
use App\Models\User;
use Database\Seeders\BukuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoDetailBukuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['level' => 'user']));
    }

    private function payloadBuku(array $override = []): array
    {
        return array_merge([
            'judul' => 'Clean Code',
            'penulis' => 'Robert C. Martin',
            'kategori' => 'Nonfiksi',
            'harga' => 95000,
            'tgl_terbit' => '2008-08-01',
        ], $override);
    }

    // ---- Pembuatan Slug & Slug Duplikat (P12 §3.2.1 Kode 3.20 & 3.21) ----

    public function test_store_membuat_slug_buku_seo_otomatis_dan_menangani_slug_duplikat()
    {
        $this->post('/buku', $this->payloadBuku(['judul' => 'Clean Code']))->assertRedirect('/buku');
        $this->post('/buku', $this->payloadBuku(['judul' => 'Clean Code']))->assertRedirect('/buku');
        $this->post('/buku', $this->payloadBuku(['judul' => 'Clean Code']))->assertRedirect('/buku');

        $slugs = Buku::orderBy('id')->pluck('buku_seo')->all();
        $this->assertSame(['clean-code', 'clean-code-1', 'clean-code-2'], $slugs);
    }

    public function test_store_dengan_judul_simbol_memakai_fallback_slug_buku()
    {
        $this->post('/buku', $this->payloadBuku(['judul' => '!!!']))->assertRedirect('/buku');
        $this->post('/buku', $this->payloadBuku(['judul' => '???']))->assertRedirect('/buku');

        $slugs = Buku::orderBy('id')->pluck('buku_seo')->all();
        $this->assertSame(['buku', 'buku-1'], $slugs);
    }

    public function test_update_mempertahankan_slug_jika_judul_sama_dan_membuat_slug_unik_jika_tabrakan()
    {
        $this->post('/buku', $this->payloadBuku(['judul' => 'Clean Code']));
        $this->post('/buku', $this->payloadBuku(['judul' => 'Refactoring']));

        $buku1 = Buku::where('buku_seo', 'clean-code')->first();
        $buku2 = Buku::where('buku_seo', 'refactoring')->first();

        // Update buku1 tanpa mengubah judul -> slug tetap 'clean-code' (bukan 'clean-code-1')
        $this->put("/buku/{$buku1->id}", $this->payloadBuku(['judul' => 'Clean Code', 'harga' => 100000]))
            ->assertRedirect('/buku');
        $this->assertSame('clean-code', $buku1->fresh()->buku_seo);

        // Update buku2 menjadi 'Clean Code' -> tabrakan dengan buku1, harus menjadi 'clean-code-1'
        $this->put("/buku/{$buku2->id}", $this->payloadBuku(['judul' => 'Clean Code']))
            ->assertRedirect('/buku');
        $this->assertSame('clean-code-1', $buku2->fresh()->buku_seo);
    }

    public function test_seeder_mengisi_buku_seo_unik_untuk_seluruh_data_buku()
    {
        $this->seed(BukuSeeder::class);

        $this->assertSame(20, Buku::count());
        $this->assertSame(0, Buku::whereNull('buku_seo')->orWhere('buku_seo', '')->count());
        $this->assertSame(20, Buku::distinct('buku_seo')->count('buku_seo'));
    }

    // ---- Halaman List Buku (P12 §3.2.3 Kode 3.24 & 3.25) ----

    public function test_halaman_list_buku_menampilkan_tautan_detail_berdasarkan_slug_filter_kategori_dan_cari()
    {
        $b1 = Buku::factory()->create(['judul' => 'Laskar Pelangi', 'buku_seo' => 'laskar-pelangi', 'kategori' => 'Fiksi']);
        $b2 = Buku::factory()->create(['judul' => 'Clean Architecture', 'buku_seo' => 'clean-architecture', 'kategori' => 'Nonfiksi']);

        // List semua
        $this->get('/list-buku')->assertOk()
            ->assertSee('Laskar Pelangi')
            ->assertSee('Clean Architecture')
            ->assertSee(route('galeri.buku', $b1->buku_seo), false)
            ->assertSee(route('galeri.buku', $b2->buku_seo), false);

        // Filter kategori Fiksi
        $this->get('/list-buku?kategori=Fiksi')->assertOk()
            ->assertSee('Laskar Pelangi')
            ->assertDontSee('Clean Architecture');

        // Filter pencarian judul
        $this->get('/list-buku?cari=Architecture')->assertOk()
            ->assertSee('Clean Architecture')
            ->assertDontSee('Laskar Pelangi');
    }

    public function test_list_buku_paginasi_12_per_halaman()
    {
        Buku::factory()->count(15)->create();

        $res1 = $this->get('/list-buku')->assertOk();
        $this->assertCount(12, $res1->viewData('data_buku'));

        $res2 = $this->get('/list-buku?page=2')->assertOk();
        $this->assertCount(3, $res2->viewData('data_buku'));
    }

    // ---- Halaman Detail Buku & Isolasi Foto Galeri (P12 §3.2.4 & §3.2.5) ----

    public function test_detail_buku_hanya_menampilkan_foto_milik_buku_yang_dipilih_dengan_lightbox()
    {
        $bukuA = Buku::factory()->create(['judul' => 'Buku Alfa', 'buku_seo' => 'buku-alfa']);
        $bukuB = Buku::factory()->create(['judul' => 'Buku Beta', 'buku_seo' => 'buku-beta']);

        Post::create([
            'buku_id' => $bukuA->id,
            'title' => 'Foto Milik Alfa 1',
            'description' => 'Halaman 1 Alfa',
            'picture' => 'posts_image/alfa1.jpg',
        ]);
        Post::create([
            'buku_id' => $bukuA->id,
            'title' => 'Foto Milik Alfa 2',
            'description' => 'Halaman 2 Alfa',
            'picture' => 'posts_image/alfa2.jpg',
        ]);
        Post::create([
            'buku_id' => $bukuB->id,
            'title' => 'Foto Milik Beta Rahasia',
            'description' => 'Halaman Beta',
            'picture' => 'posts_image/beta1.jpg',
        ]);

        $res = $this->get('/detail-buku/buku-alfa')->assertOk();

        $res->assertSee('Buku Alfa')
            ->assertSee('Foto Milik Alfa 1')
            ->assertSee('Foto Milik Alfa 2')
            ->assertSee('posts_image/alfa1.jpg', false)
            ->assertSee('posts_image/alfa2.jpg', false)
            ->assertSee('data-lightbox="galeri-buku"', false)
            ->assertSee('data-title="Foto Milik Alfa 1 - Buku Alfa"', false)
            ->assertDontSee('Foto Milik Beta Rahasia')
            ->assertDontSee('posts_image/beta1.jpg', false);
    }

    public function test_detail_buku_dengan_slug_tidak_ditemukan_mengembalikan_404()
    {
        Buku::factory()->create(['judul' => 'Buku Ada', 'buku_seo' => 'buku-ada']);

        $this->get('/detail-buku/slug-tidak-pernah-ada')->assertNotFound();
    }

    public function test_buku_create_langsung_tanpa_buku_seo_otomatis_mendapat_slug_dan_post_tanpa_gambar_diabaikan_di_detail()
    {
        $buku = Buku::create([
            'judul' => 'Dibuat Lewat Eloquent Create',
            'penulis' => 'Penulis',
            'kategori' => 'Fiksi',
            'harga' => 45000,
            'tgl_terbit' => '2026-01-01',
        ]);

        $this->assertSame('dibuat-lewat-eloquent-create', $buku->buku_seo);

        Post::create(['buku_id' => $buku->id, 'title' => 'Foto Valid', 'picture' => 'posts_image/valid.jpg']);
        Post::create(['buku_id' => $buku->id, 'title' => 'Foto Kosong Tanpa File', 'picture' => null]);

        $this->get('/list-buku')->assertOk()
            ->assertSee(route('galeri.buku', 'dibuat-lewat-eloquent-create'), false);

        $this->get('/detail-buku/dibuat-lewat-eloquent-create')->assertOk()
            ->assertSee('Foto Valid')
            ->assertDontSee('Foto Kosong Tanpa File');
    }
}
