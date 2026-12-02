<?php

namespace App\Notifications;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewBookNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $buku;
    public $user;

    public function __construct(Buku $buku, User $user)
    {
        $this->buku = $buku;
        $this->user = $user;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Buku Baru Ditambahkan')
            ->greeting('Halo Admin!')
            ->line('Ada buku baru yang telah ditambahkan ke perpustakaan.')
            ->line('Judul: ' . $this->buku->judul)
            ->line('Penulis: ' . $this->buku->penulis)
            ->line('Ditambahkan oleh: ' . $this->user->name)
            ->action('Lihat Daftar Buku', url('/buku'))
            ->line('Silakan periksa data buku tersebut.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'buku_id' => $this->buku->id,
            'judul' => $this->buku->judul,
            'penulis' => $this->buku->penulis,
            'user' => $this->user->name,
        ];
    }
}
