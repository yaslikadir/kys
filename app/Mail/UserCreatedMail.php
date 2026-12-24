<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public ?User $createdBy = null,
    ) {}

    public function build(): self
    {
        return $this->subject('Yeni kullanıcı hesabı oluşturuldu')
            ->view('emails.users.created');
    }
}
