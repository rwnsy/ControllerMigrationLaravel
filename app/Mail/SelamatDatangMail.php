<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SelamatDatangMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Data pengguna baru yang mendaftar melalui Google.
     *
     * @var \App\Models\User
     */
    public $user;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\User  $user
     * @return void
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Build the message (kompatibel dengan Laravel 8 Markdown Mailable).
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Selamat Datang di ' . config('app.name', 'EloquentModel'))
            ->markdown('emails.selamat_datang', [
                'user' => $this->user,
                'dashboardUrl' => route('home'),
            ]);
    }
}
