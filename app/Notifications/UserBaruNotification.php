<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Pengguna baru yang mendaftar melalui Google.
     *
     * @var \App\Models\User
     */
    public $newUser;

    /**
     * Create a new notification instance.
     *
     * @param  \App\Models\User  $newUser
     * @return void
     */
    public function __construct(User $newUser)
    {
        $this->newUser = $newUser;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Notifikasi Admin: Pengguna Baru Mendaftar via Google')
            ->greeting('Halo, ' . ($notifiable->name ?? 'Admin') . '!')
            ->line('Terdapat pengguna baru yang berhasil mendaftar melalui layanan Login SSO Google.')
            ->line('Nama Pengguna Baru: ' . $this->newUser->name)
            ->line('Email Pengguna Baru: ' . $this->newUser->email)
            ->action('Buka Dashboard Admin', route('home'))
            ->line('Terima kasih telah mengelola aplikasi ' . config('app.name', 'EloquentModel') . '.');
    }

    /**
     * Get the array representation of the notification (disimpan ke tabel notifications).
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'user_id' => $this->newUser->id,
            'name' => $this->newUser->name,
            'email' => $this->newUser->email,
            'message' => 'Pengguna baru mendaftar melalui Google: ' . $this->newUser->name . ' (' . $this->newUser->email . ').',
            'registered_at' => now()->format('d-m-Y H:i:s'),
        ];
    }
}
