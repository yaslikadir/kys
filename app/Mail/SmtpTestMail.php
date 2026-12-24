<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SmtpTestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $sender) {}

    public function build(): self
    {
        return $this->subject('KysLab SMTP test e-postası')
            ->view('emails.smtp-test');
    }
}
