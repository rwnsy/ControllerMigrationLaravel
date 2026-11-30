<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatangJob;
use App\Mail\LoginBaruMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Domain email kampus yang diizinkan untuk login SSO Google.
     */
    private const ALLOWED_DOMAIN = 'mail.ugm.ac.id';

    /**
     * Mengarahkan pengguna ke halaman autentikasi Google dengan parameter hd.
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|\Illuminate\Http\RedirectResponse
     */
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['hd' => self::ALLOWED_DOMAIN])
            ->redirect();
    }

    /**
     * Menangani callback dari Google OAuth, memvalidasi domain @mail.ugm.ac.id,
     * membuat/memperbarui user, mengirim email & notifikasi via Queue, dan login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function callback(Request $request)
    {
        // Jika pengguna membatalkan proses login di halaman Google (mis. error=access_denied)
        if ($request->filled('error')) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google dibatalkan.');
        }

        // Cegah pemrosesan callback ganda untuk authorization code yang sama dalam sesi yang sama
        $oauthCode = (string) $request->query('code', '');
        if ($oauthCode !== '' && $request->session()->get('last_google_oauth_code') === $oauthCode) {
            return Auth::check()
                ? redirect()->route('home')
                : redirect()->route('login');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Autentikasi Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $email = trim((string) $googleUser->getEmail());
        $googleId = trim((string) $googleUser->getId());

        if ($email === '' || $googleId === '') {
            return redirect()->route('login')
                ->with('error', 'Gagal memperoleh informasi email dari akun Google.');
        }

        // Validasi ulang domain email secara aman dan case-insensitive (@mail.ugm.ac.id)
        if (!$this->isAllowedCampusEmail($email)) {
            return redirect()->route('login')
                ->with('error', 'Akses ditolak. Hanya email UGM (@mail.ugm.ac.id) yang diperbolehkan untuk login.');
        }

        // Cari user berdasarkan google_id atau email
        $user = User::where('google_id', $googleId)
            ->orWhereRaw('LOWER(email) = ?', [Str::lower($email)])
            ->first();

        $isNewUser = false;

        if (!$user) {
            $isNewUser = true;
            $user = User::create([
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'email' => Str::lower($email),
                'google_id' => $googleId,
                'avatar' => $googleUser->getAvatar(),
                'level' => 'user',
                'password' => null,
                'email_verified_at' => now(),
            ]);
        } else {
            $user->update([
                'google_id' => $googleId,
                'avatar' => $googleUser->getAvatar() ?: $user->avatar,
                'email_verified_at' => $user->email_verified_at ?: now(),
            ]);
        }

        // Autentikasi user dan regenerasi session untuk mencegah session fixation
        Auth::login($user);
        $request->session()->regenerate();

        if ($oauthCode !== '') {
            $request->session()->put('last_google_oauth_code', $oauthCode);
        }

        // Jika pengguna baru pertama kali mendaftar via Google:
        // 1. Dispatch KirimEmailSelamatDatangJob ke Queue untuk mengirim SelamatDatangMail
        // 2. Kirim notifikasi (mail + database via Queue) kepada seluruh akun admin
        if ($isNewUser) {
            KirimEmailSelamatDatangJob::dispatch($user);

            $admins = User::where('level', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new UserBaruNotification($user));
            }
        }

        // Kirim email informasi login baru setiap kali pengguna berhasil login (via Queue)
        $loginTime = now()->format('d-m-Y H:i:s');
        $ipAddress = (string) ($request->ip() ?: '127.0.0.1');
        Mail::to($user->email)->queue(new LoginBaruMail($user, $loginTime, $ipAddress));

        return redirect()->route('home');
    }

    /**
     * Memeriksa apakah email memiliki domain @mail.ugm.ac.id secara aman & case-insensitive.
     *
     * @param  string  $email
     * @return bool
     */
    private function isAllowedCampusEmail(string $email): bool
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $parts = explode('@', Str::lower($email));
        if (count($parts) !== 2 || $parts[0] === '') {
            return false;
        }

        return $parts[1] === self::ALLOWED_DOMAIN;
    }
}
