<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SampulKategoriTest extends TestCase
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

    // ---- Upload sampul & kategori pada store (P11 §3.1.3 & §3.2.1) ----

    public function test_store_dengan_upload_sampul_dan_kategori_menyimpan_file_di_disk_public()
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('cover.jpg', 300, 400);

        $this->post('/buku', $this->payloadBuku(['sampul' => $file]))
            ->assertRedirect('/buku')
            ->assertSessionHas('success', 'Data buku berhasil ditambahkan.');

        $buku = Buku::first();
        $this->assertNotNull($buku->sampul);
        $this->assertStringStartsWith('sampul-buku/', $buku->sampul);
        $this->assertSame('Nonfiksi', $buku->kategori);
        Storage::disk('public')->assertExists($buku->sampul);
    }

    public function test_store_tanpa_sampul_dan_tanpa_kategori_memakai_default_fiksi()
    {
        Storage::fake('public');
        $data = $this->payloadBuku();
        unset($data['kategori']);

        $this->post('/buku', $data)->assertRedirect('/buku');

        $buku = Buku::first();
        $this->assertNull($buku->sampul);
        $this->assertSame('Fiksi', $buku->kategori);
    }

    public function test_validasi_kategori_tidak_valid_ditolak()
    {
        $this->post('/buku', $this->payloadBuku(['kategori' => 'Komik']))
            ->assertSessionHasErrors(['kategori' => 'Kategori buku harus Fiksi atau Nonfiksi.']);

        $this->assertSame(0, Buku::count());
    }

    public function test_validasi_sampul_bukan_gambar_atau_melebihi_2mb_ditolak()
    {
        Storage::fake('public');

        $pdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
        $this->post('/buku', $this->payloadBuku(['sampul' => $pdf]))
            ->assertSessionHasErrors('sampul');

        $besar = UploadedFile::fake()->image('besar.png')->size(2500); // > 2048 KB
        $this->post('/buku', $this->payloadBuku(['sampul' => $besar]))
            ->assertSessionHasErrors(['sampul' => 'Ukuran foto sampul maksimal 2 MB.']);

        $this->assertSame(0, Buku::count());
    }

    // ---- Edit & ganti sampul pada update (P11 §3.1.5) ----

    public function test_update_mengganti_sampul_menghapus_file_lama_dan_menyimpan_file_baru()
    {
        Storage::fake('public');
        $pathLama = UploadedFile::fake()->image('lama.jpg')->store('sampul-buku', 'public');
        $buku = Buku::factory()->create(['sampul' => $pathLama, 'kategori' => 'Fiksi']);

        $fileBaru = UploadedFile::fake()->image('baru.png');
        $this->put("/buku/{$buku->id}", $this->payloadBuku([
            'judul' => 'Clean Code Edisi 2',
            'kategori' => 'Nonfiksi',
            'sampul' => $fileBaru,
        ]))->assertRedirect('/buku')
          ->assertSessionHas('success', 'Data buku berhasil diperbarui.');

        $buku->refresh();
        $this->assertNotSame($pathLama, $buku->sampul);
        $this->assertSame('Nonfiksi', $buku->kategori);
        Storage::disk('public')->assertMissing($pathLama);
        Storage::disk('public')->assertExists($buku->sampul);
    }

    public function test_update_tanpa_upload_sampul_baru_mempertahankan_sampul_lama()
    {
        Storage::fake('public');
        $pathLama = UploadedFile::fake()->image('tetap.jpg')->store('sampul-buku', 'public');
        $buku = Buku::factory()->create(['sampul' => $pathLama, 'kategori' => 'Fiksi']);

        $this->put("/buku/{$buku->id}", $this->payloadBuku([
            'judul' => 'Judul Diperbarui Tanpa Ganti Sampul',
            'kategori' => 'Fiksi',
        ]))->assertRedirect('/buku');

        $buku->refresh();
        $this->assertSame($pathLama, $buku->sampul);
        Storage::disk('public')->assertExists($pathLama);
    }

    public function test_halaman_edit_menampilkan_preview_sampul_lama_atau_pesan_kosong()
    {
        Storage::fake('public');
        $pathLama = UploadedFile::fake()->image('preview.jpg')->store('sampul-buku', 'public');
        $denganSampul = Buku::factory()->create(['sampul' => $pathLama]);
        $tanpaSampul = Buku::factory()->create(['sampul' => null]);

        $this->get("/buku/{$denganSampul->id}/edit")->assertOk()
            ->assertSee('storage/' . $pathLama, false)
            ->assertSee('Kosongkan jika tidak ingin mengganti foto sampul.');

        $this->get("/buku/{$tanpaSampul->id}/edit")->assertOk()
            ->assertSee('Belum ada foto sampul.');
    }

    // ---- Hapus buku & file sampul pada destroy (P11 §3.1.6) ----

    public function test_destroy_menghapus_record_buku_dan_file_sampul_dari_storage()
    {
        Storage::fake('public');
        $pathSampul = UploadedFile::fake()->image('hapus.jpg')->store('sampul-buku', 'public');
        $buku = Buku::factory()->create(['sampul' => $pathSampul]);

        Storage::disk('public')->assertExists($pathSampul);

        $this->delete("/buku/{$buku->id}")
            ->assertRedirect('/buku')
            ->assertSessionHas('success', 'Data buku berhasil dihapus.');

        $this->assertDatabaseMissing('books', ['id' => $buku->id]);
        Storage::disk('public')->assertMissing($pathSampul);
    }

    // ---- Tampilan Card, Tabel, dan Dashboard (P11 §3.1.4, §3.2.2, §3.2.3) ----

    public function test_index_menampilkan_tab_card_dan_tabel_beserta_sampul_dan_placeholder()
    {
        Storage::fake('public');
        $pathSampul = UploadedFile::fake()->image('card.jpg')->store('sampul-buku', 'public');
        Buku::factory()->create(['judul' => 'Buku Bersampul', 'kategori' => 'Nonfiksi', 'sampul' => $pathSampul]);
        Buku::factory()->create(['judul' => 'Buku Polos', 'kategori' => 'Fiksi', 'sampul' => null]);

        $this->get('/buku')->assertOk()
            ->assertSee('Tampilan Card')
            ->assertSee('Tampilan Tabel')
            ->assertSee('id="tab-card"', false)
            ->assertSee('id="tab-table"', false)
            ->assertSee('storage/' . $pathSampul, false)
            ->assertSee('Tidak ada sampul')
            ->assertSee('Nonfiksi')
            ->assertSee('Fiksi');
    }

    public function test_dashboard_menampilkan_koleksi_buku_dengan_card()
    {
        Storage::fake('public');
        $pathSampul = UploadedFile::fake()->image('dash.jpg')->store('sampul-buku', 'public');
        Buku::factory()->create(['judul' => 'Koleksi Dashboard 1', 'kategori' => 'Nonfiksi', 'harga' => 88000, 'sampul' => $pathSampul]);
        Buku::factory()->create(['judul' => 'Koleksi Dashboard 2', 'kategori' => 'Fiksi', 'harga' => 44000, 'sampul' => null]);

        $this->get('/home')->assertOk()
            ->assertViewHas('bukus')
            ->assertSee('Koleksi Buku')
            ->assertSee('Koleksi Dashboard 1')
            ->assertSee('Koleksi Dashboard 2')
            ->assertSee('Rp 88.000')
            ->assertSee('storage/' . $pathSampul, false)
            ->assertSee('Tidak ada sampul');
    }
}
