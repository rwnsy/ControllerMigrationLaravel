<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Menampilkan ringkasan nyata dan koleksi buku pada dashboard (P11 & BAB XIII).
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $bukus = Buku::withCount(['photos' => function ($query) {
            $query->whereNotNull('picture')->where('picture', '!=', '');
        }])->latest()->get();

        $ringkasan = [
            'total_buku' => $bukus->count(),
            'total_fiksi' => $bukus->where('kategori', 'Fiksi')->count(),
            'total_nonfiksi' => $bukus->where('kategori', 'Nonfiksi')->count(),
            'total_foto' => Post::whereNotNull('picture')->where('picture', '!=', '')->count(),
        ];

        return view('home', compact('bukus', 'ringkasan'));
    }

    /**
     * Menandai seluruh notifikasi admin yang belum dibaca sebagai sudah dibaca (BAB XIII).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function bacaSemua(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->unreadNotifications->markAsRead();
            $user->unsetRelation('unreadNotifications');
            $user->unsetRelation('notifications');
        }

        return redirect()->back()
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}
