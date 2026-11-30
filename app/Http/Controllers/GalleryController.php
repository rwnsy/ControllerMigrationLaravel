<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Menampilkan daftar foto galeri yang memiliki gambar (P12 Kode 3.7).
     */
    public function index()
    {
        $galleries = Post::with('buku')
            ->whereNotNull('picture')
            ->where('picture', '!=', '')
            ->orderBy('id', 'desc')
            ->paginate(30);

        return view('gallery.index', compact('galleries'));
    }

    /**
     * Menampilkan form upload foto galeri (P12 Kode 3.12).
     */
    public function create()
    {
        $books = Buku::orderBy('judul')->get();

        return view('gallery.create', compact('books'));
    }

    /**
     * Menyimpan foto baru ke galeri dan disk public (P12 Kode 3.13).
     */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:books,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'buku_id.required' => 'Buku pemilik foto wajib dipilih.',
            'buku_id.exists' => 'Buku yang dipilih tidak valid.',
            'title.required' => 'Judul foto wajib diisi.',
            'title.max' => 'Judul foto maksimal 255 karakter.',
            'picture.required' => 'File gambar wajib diunggah.',
            'picture.image' => 'File yang diunggah harus berupa gambar.',
            'picture.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'picture.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $post = new Post();
        $post->buku_id = $request->buku_id;
        $post->title = $request->title;
        $post->description = $request->description;

        if ($request->hasFile('picture')) {
            $post->picture = $request->file('picture')
                ->store('posts_image', 'public');
        }

        $post->save();

        return redirect()->route('gallery.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit foto galeri (P12 §3.1.8).
     */
    public function edit($id)
    {
        $gallery = Post::findOrFail($id);
        $books = Buku::orderBy('judul')->get();

        return view('gallery.edit', compact('gallery', 'books'));
    }

    /**
     * Memperbarui data foto galeri dan mengganti file gambar bila ada (P12 Kode 3.16).
     */
    public function update(Request $request, $id)
    {
        $gallery = Post::findOrFail($id);

        $request->validate([
            'buku_id' => 'required|exists:books,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'buku_id.required' => 'Buku pemilik foto wajib dipilih.',
            'buku_id.exists' => 'Buku yang dipilih tidak valid.',
            'title.required' => 'Judul foto wajib diisi.',
            'title.max' => 'Judul foto maksimal 255 karakter.',
            'picture.image' => 'File yang diunggah harus berupa gambar.',
            'picture.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'picture.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $gallery->buku_id = $request->buku_id;
        $gallery->title = $request->title;
        $gallery->description = $request->description;

        if ($request->hasFile('picture')) {
            if ($gallery->picture && Storage::disk('public')->exists($gallery->picture)) {
                Storage::disk('public')->delete($gallery->picture);
            }

            $gallery->picture = $request->file('picture')
                ->store('posts_image', 'public');
        }

        $gallery->save();

        return redirect()->route('gallery.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    /**
     * Menghapus foto galeri dari database dan Storage (P12 Kode 3.17).
     */
    public function destroy($id)
    {
        $gallery = Post::findOrFail($id);

        if ($gallery->picture && Storage::disk('public')->exists($gallery->picture)) {
            Storage::disk('public')->delete($gallery->picture);
        }

        $gallery->delete();

        return redirect()->route('gallery.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
