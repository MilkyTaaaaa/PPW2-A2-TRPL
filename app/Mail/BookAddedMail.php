<?php

namespace App\Mail;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookAddedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Buku $buku;
    public User $user;

    public function __construct(Buku $buku, User $user)
    {
        $this->buku = $buku;
        $this->user = $user;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Buku Baru: ' . $this->buku->judul,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.book_added',
            with: [
                'buku' => $this->buku,
                'user' => $this->user,
            ],
        );
    }
}
