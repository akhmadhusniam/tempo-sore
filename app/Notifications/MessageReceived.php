<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Kabar untuk admin: ada pesan dari halaman kontak. Membalas email ini langsung ke pengirimnya. */
class MessageReceived extends Notification
{
    public function __construct(public Message $contact) {}

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(): MailMessage
    {
        return (new MailMessage)->subject("Pesan baru dari {$this->contact->name}")
            ->replyTo($this->contact->email, $this->contact->name)
            ->view('mail.contact', ['contact' => $this->contact]);
    }
}
