<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LoginBaruMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Pengguna yang berhasil login.
     *
     * @var \App\Models\User
     */
    public $user;

    /**
     * Waktu login aktual.
     *
     * @var string
     */
    public $loginTime;

    /**
     * Alamat IP saat login.
     *
     * @var string
     */
    public $ipAddress;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\User  $user
     * @param  string  $loginTime
     * @param  string  $ipAddress
     * @return void
     */
    public function __construct(User $user, string $loginTime, string $ipAddress)
    {
        $this->user = $user;
        $this->loginTime = $loginTime;
        $this->ipAddress = $ipAddress;
    }

    /**
     * Build the message (kompatibel dengan Laravel 8).
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Informasi Login Baru - ' . config('app.name', 'EloquentModel'))
            ->markdown('emails.login_baru', [
                'user' => $this->user,
                'loginTime' => $this->loginTime,
                'ipAddress' => $this->ipAddress,
                'dashboardUrl' => route('home'),
            ]);
    }
}
