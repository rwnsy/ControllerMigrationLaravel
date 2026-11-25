<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Menampilkan koleksi buku dan notifikasi admin pada dashboard (P11 & BAB XIII).
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $bukus = Buku::latest()->get();

        return view('home', compact('bukus'));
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
