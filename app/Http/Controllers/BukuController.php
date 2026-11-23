<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    /**
     * Daftar buku: filter penulis, pencarian judul, statistik, pagination (P6 + P8 + P11).
     */
    public function index(Request $request)
    {
        $nama_penulis = $request->query('penulis');
        $kata_kunci = $request->query('cari');

        $query = Buku::query();

        if ($nama_penulis) {
            $query->where('penulis', $nama_penulis);
        }

        if ($kata_kunci) {
            $query->where('judul', 'like', '%' . $kata_kunci . '%');
        }

        $batas = 5;
        $data_buku = $query
            ->orderBy('id', 'desc')
            ->paginate($batas)
            ->withQueryString();

        $daftar_penulis = Buku::select('penulis')
            ->distinct()
            ->orderBy('penulis')
            ->pluck('penulis');

        $jumlah_buku = Buku::count();
        $no = $batas * ($data_buku->currentPage() - 1);
        $total_harga = (int) Buku::sum('harga');
        $harga_tertinggi = (int) Buku::max('harga');
        $harga_terendah = (int) Buku::min('harga');

        return view('buku.index', compact(
            'data_buku',
            'daftar_penulis',
            'nama_penulis',
            'kata_kunci',
            'jumlah_buku',
            'no',
            'total_harga',
            'harga_tertinggi',
            'harga_terendah'
        ));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $this->validate(
            $request,
            $this->aturanValidasi(),
            $this->pesanValidasi()
        );

        $buku = new Buku();
        $buku->judul = $request->judul;
        $buku->buku_seo = $this->generateUniqueSlug($request->judul);
        $buku->penulis = $request->penulis;
        $buku->kategori = $request->kategori ?? 'Fiksi';
        $buku->harga = $request->harga;
        $buku->tgl_terbit = $request->tgl_terbit;

        if ($request->hasFile('sampul')) {
            $buku->sampul = $request->file('sampul')
                ->store('sampul-buku', 'public');
        }

        $buku->save();

        return redirect('/buku')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $this->validate(
            $request,
            $this->aturanValidasi(),
            $this->pesanValidasi()
        );

        $buku->judul = $request->judul;
        $buku->buku_seo = $this->generateUniqueSlug($request->judul, $buku->id);
        $buku->penulis = $request->penulis;
        $buku->kategori = $request->kategori ?? $buku->kategori ?? 'Fiksi';
        $buku->harga = $request->harga;
        $buku->tgl_terbit = $request->tgl_terbit;

        if ($request->hasFile('sampul')) {
            if ($buku->sampul && Storage::disk('public')->exists($buku->sampul)) {
                Storage::disk('public')->delete($buku->sampul);
            }

            $buku->sampul = $request->file('sampul')
                ->store('sampul-buku', 'public');
        }

        $buku->save();

        return redirect('/buku')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $buku = Buku::with('photos')->findOrFail($id);

        if ($buku->sampul && Storage::disk('public')->exists($buku->sampul)) {
            Storage::disk('public')->delete($buku->sampul);
        }

        // Hapus berkas fisik foto galeri terkait sebelum cascade DB menghapus record (D-11 / P12 §3.1.1).
        foreach ($buku->photos as $photo) {
            if ($photo->picture && Storage::disk('public')->exists($photo->picture)) {
                Storage::disk('public')->delete($photo->picture);
            }
        }

        $buku->delete();

        return redirect('/buku')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    /**
     * Pencarian judul ATAU penulis (P8 Listing 3.18).
     */
    public function search(Request $request)
    {
        $kata_kunci = $request->query('cari');

        $query = Buku::query();

        if ($kata_kunci !== null && $kata_kunci !== '') {
            $query->where(function ($subQuery) use ($kata_kunci) {
                $subQuery->where('judul', 'like', '%' . $kata_kunci . '%')
                    ->orWhere('penulis', 'like', '%' . $kata_kunci . '%');
            });
        }

        $batas = 5;
        $data_buku = $query
            ->orderBy('id', 'desc')
            ->paginate($batas);

        $data_buku->appends($request->query());
        $no = $batas * ($data_buku->currentPage() - 1);

        return view('buku.search', compact('data_buku', 'kata_kunci', 'no'));
    }

    /**
     * Halaman List Buku dengan pencarian judul dan filter kategori (P12 Kode 3.24).
     */
    public function listBuku(Request $request)
    {
        $kata_kunci = $request->query('cari');
        $kategori = $request->query('kategori');

        $query = Buku::query();

        if ($kata_kunci) {
            $query->where('judul', 'like', '%' . $kata_kunci . '%');
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $data_buku = $query->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('buku.list_buku', compact(
            'data_buku',
            'kata_kunci',
            'kategori'
        ));
    }

    /**
     * Halaman Detail Buku berdasarkan slug buku_seo dan foto galeri terkait (P12 Kode 3.27).
     */
    public function galbuku($title)
    {
        $buku = Buku::with(['photos' => function ($query) {
            $query->whereNotNull('picture')
                ->where('picture', '!=', '')
                ->orderBy('id', 'desc');
        }])
            ->where('buku_seo', $title)
            ->firstOrFail();

        return view('buku.detail_buku', compact('buku'));
    }

    /**
     * Membuat slug unik dari judul buku (P12 Kode 3.20).
     */
    private function generateUniqueSlug($title, $ignoreId = null)
    {
        $baseSlug = Str::slug($title);

        if (empty($baseSlug)) {
            $baseSlug = 'buku';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Buku::where('buku_seo', $slug)
                ->when($ignoreId, function ($query, $ignoreId) {
                    return $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function aturanValidasi()
    {
        return [
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'kategori' => 'nullable|in:Fiksi,Nonfiksi',
            'harga' => 'required|numeric|min:0',
            'tgl_terbit' => 'required|date',
            'sampul' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function pesanValidasi()
    {
        return [
            'judul.required' => 'Judul buku wajib diisi.',
            'judul.string' => 'Judul buku harus berupa teks.',
            'judul.max' => 'Judul buku maksimal 255 karakter.',

            'penulis.required' => 'Nama penulis wajib diisi.',
            'penulis.string' => 'Nama penulis harus berupa teks.',
            'penulis.max' => 'Nama penulis maksimal 255 karakter.',

            'kategori.in' => 'Kategori buku harus Fiksi atau Nonfiksi.',

            'harga.required' => 'Harga buku wajib diisi.',
            'harga.numeric' => 'Harga buku harus berupa angka.',
            'harga.min' => 'Harga buku tidak boleh kurang dari nol.',

            'tgl_terbit.required' => 'Tanggal terbit wajib diisi.',
            'tgl_terbit.date' => 'Tanggal terbit harus berupa tanggal yang valid.',

            'sampul.image' => 'Foto sampul harus berupa berkas gambar.',
            'sampul.mimes' => 'Format foto sampul harus JPG, JPEG, PNG, atau WEBP.',
            'sampul.max' => 'Ukuran foto sampul maksimal 2 MB.',
        ];
    }
}
