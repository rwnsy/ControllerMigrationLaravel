<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Database\Seeders\BukuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seluruh fitur buku memerlukan login (P10); user biasa boleh mengelola buku.
        $this->actingAs(User::factory()->create(['level' => 'user']));
    }

    private function dataValid(array $override = []): array
    {
        return array_merge([
            'judul' => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'harga' => 75000,
            'tgl_terbit' => '2005-09-01',
        ], $override);
    }

    // ---- Seeder & model (P6) ----

    public function test_seeder_membuat_20_buku_dengan_penulis_dari_daftar_tetap()
    {
        $this->seed(BukuSeeder::class);

        $this->assertSame(20, Buku::count());
        $boleh = ['Andrea Hirata', 'Dewi Lestari', 'Tere Liye', 'Pramoedya Ananta Toer', 'Habiburrahman El Shirazy'];
        foreach (Buku::all() as $b) {
            $this->assertContains($b->penulis, $boleh);
            $this->assertGreaterThanOrEqual(10000, $b->harga);
            $this->assertLessThanOrEqual(100000, $b->harga);
        }
    }

    public function test_model_memakai_tabel_books_dan_cast_tanggal()
    {
        $buku = Buku::factory()->create(['tgl_terbit' => '2020-01-31']);
        $this->assertSame('books', $buku->getTable());
        $this->assertSame('31-01-2020', $buku->fresh()->tgl_terbit->format('d-m-Y'));
    }

    // ---- Index, format, urutan, kosong (P6, P8) ----

    public function test_index_menampilkan_format_rupiah_dan_tanggal()
    {
        Buku::factory()->create(['judul' => 'Buku A', 'harga' => 123000, 'tgl_terbit' => '2026-10-20']);

        $this->get('/buku')->assertOk()
            ->assertSee('Rp 123.000')
            ->assertSee('20-10-2026');
    }

    public function test_index_kosong_menampilkan_pesan_dan_statistik_nol()
    {
        $this->get('/buku')->assertOk()
            ->assertSee('Buku tidak ditemukan.')
            ->assertSee('0 buku')
            ->assertSee('Rp 0');
    }

    public function test_index_urut_id_menurun_dan_pagination_5_per_halaman()
    {
        Buku::factory()->count(12)->create();
        $terbaru = Buku::orderByDesc('id')->first();

        $res = $this->get('/buku')->assertOk();
        $this->assertCount(5, $res->viewData('data_buku'));
        $this->assertSame($terbaru->id, $res->viewData('data_buku')->first()->id);

        $this->assertCount(5, $this->get('/buku?page=2')->viewData('data_buku'));
        $this->assertCount(2, $this->get('/buku?page=3')->viewData('data_buku'));
    }

    public function test_nomor_urut_berlanjut_antar_halaman()
    {
        Buku::factory()->count(7)->create();

        $this->get('/buku?page=2')->assertOk()->assertViewHas('no', 5);
    }

    // ---- Statistik (P6) ----

    public function test_statistik_menghitung_count_sum_max_min()
    {
        Buku::factory()->create(['harga' => 10000]);
        Buku::factory()->create(['harga' => 50000]);
        Buku::factory()->create(['harga' => 30000]);

        $this->get('/buku')->assertOk()
            ->assertViewHas('jumlah_buku', 3)
            ->assertViewHas('total_harga', 90000)
            ->assertViewHas('harga_tertinggi', 50000)
            ->assertViewHas('harga_terendah', 10000)
            ->assertSee('Rp 90.000')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 10.000');
    }

    // ---- Filter penulis & cari judul (P6) ----

    public function test_filter_penulis()
    {
        Buku::factory()->create(['penulis' => 'Tere Liye', 'judul' => 'Hafalan']);
        Buku::factory()->create(['penulis' => 'Dewi Lestari', 'judul' => 'Supernova']);

        $res = $this->get('/buku?penulis=' . urlencode('Tere Liye'))->assertOk();
        $this->assertCount(1, $res->viewData('data_buku'));
        $res->assertSee('Hafalan')->assertDontSee('Supernova');
        $this->assertEquals(['Dewi Lestari', 'Tere Liye'], $res->viewData('daftar_penulis')->all());
    }

    public function test_cari_judul_sebagian_dan_hasil_kosong()
    {
        Buku::factory()->create(['judul' => 'Bumi Manusia']);
        Buku::factory()->create(['judul' => 'Anak Semua Bangsa']);

        $this->get('/buku?cari=manus')->assertOk()
            ->assertSee('Bumi Manusia')->assertDontSee('Anak Semua Bangsa');

        $this->get('/buku?cari=tidakada')->assertOk()
            ->assertSee('Buku tidak ditemukan.');
    }

    public function test_cari_dan_filter_dipertahankan_di_link_pagination()
    {
        Buku::factory()->count(8)->create(['penulis' => 'Tere Liye']);

        $this->get('/buku?penulis=' . urlencode('Tere Liye'))->assertOk()
            ->assertSee('penulis=Tere%20Liye&amp;page=2', false);
    }

    // ---- Create / Store (P8) ----

    public function test_halaman_create_tampil_dengan_input_tanggal()
    {
        $this->get('/buku/create')->assertOk()->assertSee('type="date"', false);
    }

    public function test_store_menyimpan_dan_flash_success()
    {
        $this->post('/buku', $this->dataValid())
            ->assertRedirect('/buku')
            ->assertSessionHas('success', 'Data buku berhasil ditambahkan.');

        $this->assertDatabaseHas('books', ['judul' => 'Laskar Pelangi', 'harga' => 75000]);
        $this->get('/buku')->assertSee('Data buku berhasil ditambahkan.');
    }

    public function test_store_validasi_data_kosong_dengan_pesan_indonesia()
    {
        $this->from('/buku/create')->post('/buku', [])
            ->assertRedirect('/buku/create')
            ->assertSessionHasErrors([
                'judul' => 'Judul buku wajib diisi.',
                'penulis' => 'Nama penulis wajib diisi.',
                'harga' => 'Harga buku wajib diisi.',
                'tgl_terbit' => 'Tanggal terbit wajib diisi.',
            ]);
        $this->assertSame(0, Buku::count());
    }

    public function test_store_validasi_harga_dan_tanggal_tidak_valid()
    {
        $this->post('/buku', $this->dataValid(['harga' => 'abc']))
            ->assertSessionHasErrors(['harga' => 'Harga buku harus berupa angka.']);

        $this->post('/buku', $this->dataValid(['harga' => -1]))
            ->assertSessionHasErrors(['harga' => 'Harga buku tidak boleh kurang dari nol.']);

        $this->post('/buku', $this->dataValid(['tgl_terbit' => 'bukan-tanggal']))
            ->assertSessionHasErrors(['tgl_terbit' => 'Tanggal terbit harus berupa tanggal yang valid.']);

        $this->post('/buku', $this->dataValid(['judul' => str_repeat('a', 256)]))
            ->assertSessionHasErrors(['judul' => 'Judul buku maksimal 255 karakter.']);

        $this->assertSame(0, Buku::count());
    }

    public function test_form_menampilkan_pesan_error_dan_old_input()
    {
        $this->from('/buku/create')->followingRedirects()
            ->post('/buku', $this->dataValid(['judul' => '', 'penulis' => 'Tere Liye']))
            ->assertSee('Judul buku wajib diisi.')
            ->assertSee('value="Tere Liye"', false);
    }

    // ---- Edit / Update (P8) ----

    public function test_edit_menampilkan_data_lama()
    {
        $buku = Buku::factory()->create(['judul' => 'Judul Lama', 'tgl_terbit' => '2021-03-04']);

        $this->get("/buku/{$buku->id}/edit")->assertOk()
            ->assertSee('Judul Lama')
            ->assertSee('value="2021-03-04"', false);
    }

    public function test_update_mengubah_data_dan_flash()
    {
        $buku = Buku::factory()->create();

        $this->put("/buku/{$buku->id}", $this->dataValid(['judul' => 'Judul Baru']))
            ->assertRedirect('/buku')
            ->assertSessionHas('success', 'Data buku berhasil diperbarui.');

        $this->assertDatabaseHas('books', ['id' => $buku->id, 'judul' => 'Judul Baru']);
    }

    public function test_update_validasi_gagal_tidak_mengubah_data()
    {
        $buku = Buku::factory()->create(['judul' => 'Tetap']);

        $this->put("/buku/{$buku->id}", $this->dataValid(['judul' => '']))
            ->assertSessionHasErrors('judul');

        $this->assertDatabaseHas('books', ['id' => $buku->id, 'judul' => 'Tetap']);
    }

    public function test_edit_dan_update_id_tidak_ada_404()
    {
        $this->get('/buku/9999/edit')->assertNotFound();
        $this->put('/buku/9999', $this->dataValid())->assertNotFound();
    }

    // ---- Destroy (P8) ----

    public function test_destroy_menghapus_dan_flash()
    {
        $buku = Buku::factory()->create();

        $this->delete("/buku/{$buku->id}")
            ->assertRedirect('/buku')
            ->assertSessionHas('success', 'Data buku berhasil dihapus.');

        $this->assertDatabaseMissing('books', ['id' => $buku->id]);
        $this->delete('/buku/9999')->assertNotFound();
    }

    // ---- Search (P8) ----

    public function test_search_cocok_judul_atau_penulis()
    {
        Buku::factory()->create(['judul' => 'Ayat-Ayat Cinta', 'penulis' => 'Habiburrahman El Shirazy']);
        Buku::factory()->create(['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata']);

        $this->get('/buku/search?cari=cinta')->assertOk()
            ->assertSee('Ayat-Ayat Cinta')->assertDontSee('Laskar Pelangi');

        $this->get('/buku/search?cari=hirata')->assertOk()
            ->assertSee('Laskar Pelangi')->assertDontSee('Ayat-Ayat Cinta');
    }

    public function test_search_tanpa_kata_kunci_menampilkan_semua_dan_kosong_ada_pesan()
    {
        Buku::factory()->count(3)->create();
        $this->assertCount(3, $this->get('/buku/search')->viewData('data_buku'));

        $this->get('/buku/search?cari=zzzz')->assertOk()
            ->assertSee('Data buku tidak ditemukan.');
    }

    public function test_search_pagination_5_dan_mempertahankan_kata_kunci()
    {
        Buku::factory()->count(7)->create(['judul' => 'Seri Petualangan']);

        $res = $this->get('/buku/search?cari=petualangan')->assertOk();
        $this->assertCount(5, $res->viewData('data_buku'));
        $res->assertSee('cari=petualangan', false)
            ->assertSee('value="petualangan"', false)
            ->assertSee(route('buku.index'), false);

        $this->assertCount(2, $this->get('/buku/search?cari=petualangan&page=2')->viewData('data_buku'));
    }

    // ---- Route ----

    public function test_buku_search_tidak_tertangkap_route_resource_dan_route_bernama()
    {
        $this->assertSame(url('/buku/search'), route('buku.search'));
        foreach (['buku.index', 'buku.create', 'buku.store', 'buku.edit', 'buku.update', 'buku.destroy'] as $n) {
            $this->assertTrue(\Route::has($n), "route $n tidak ada");
        }
    }

    public function test_route_posts_peninggalan_p5_tetap_ada()
    {
        $this->get('/posts')->assertOk()->assertSee('Posts');
    }

    public function test_form_memuat_token_csrf()
    {
        // Pada testing, verifikasi CSRF dinonaktifkan oleh Laravel; di sini hanya memastikan token ada di form.
        $this->get('/buku/create')->assertSee('name="_token"', false);
    }
}
