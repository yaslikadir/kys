<?php

namespace App\Mail;

use App\Models\FormSubmission;
use App\Models\ManagedForm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FormSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ManagedForm $form,
        public FormSubmission $submission,
        public string $mode = 'admin',
        public string $autoresponderText = ''
    ) {}

    public function build()
    {
        if ($this->mode === 'autoresponder') {
            return $this->subject($this->form->autoresponder_subject ?: 'Form yanıtınız alındı')
                ->view('emails.forms.autoresponder')
                ->with(['form' => $this->form, 'submission' => $this->submission, 'messageText' => $this->autoresponderText]);
        }

        $mail = $this->subject($this->form->notification_email_subject ?: 'Yeni form yanıtı: '.$this->form->name)
            ->view('emails.forms.notification')
            ->with([
                'form' => $this->form,
                'submission' => $this->submission,
                'submissionUrl' => route('form-submissions.show', $this->submission),
                'includeData' => $this->form->notification_include_data,
            ]);

        foreach (($this->form->fields ?? []) as $field) {
            if (($field['type'] ?? null) !== 'email') continue;
            $email = data_get($this->submission->payload, $field['name'] ?? '');
            if (is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $mail->replyTo($email);
                break;
            }
        }

        return $mail;
    }
}
