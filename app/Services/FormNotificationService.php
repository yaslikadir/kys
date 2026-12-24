<?php

namespace App\Services;

use App\Mail\FormSubmissionMail;
use App\Models\FormSubmission;
use Illuminate\Support\Facades\Mail;
use Throwable;

class FormNotificationService
{
    public function sendAdminNotification(FormSubmission $submission): bool
    {
        $submission->loadMissing('form');

        if ((string) setting('notify_new_contact_form', '1') !== '1') {
            $submission->update(['notification_status' => 'disabled', 'notification_error' => null]);
            return false;
        }

        $form = $submission->form;
        $globalRecipient = (string) setting('notify_admin_email', '');
        $configuredRecipients = $globalRecipient !== ''
            ? [$globalRecipient]
            : ($form->notification_emails ?: config('forms.default_recipients', []));
        $recipients = array_values(array_unique(array_filter(
            $configuredRecipients,
            fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL)
        )));
        if (!$recipients) {
            $submission->update(['notification_status' => 'not_configured', 'notification_error' => 'Bildirim alıcısı ayarlanmamış.']);
            return false;
        }

        $submission->increment('notification_attempts');
        $submission->update(['notification_status' => 'sending', 'notification_error' => null]);
        try {
            Mail::to($recipients)->send(new FormSubmissionMail($form, $submission, 'admin'));
            $submission->update(['notification_status' => 'sent', 'notification_sent_at' => now(), 'notification_error' => null]);
            return true;
        } catch (Throwable $exception) {
            $submission->update(['notification_status' => 'failed', 'notification_error' => mb_substr($exception->getMessage(), 0, 3000)]);
            return false;
        }
    }

    public function sendAutoresponder(FormSubmission $submission): bool
    {
        $submission->loadMissing('form');
        $form = $submission->form;
        if (!$form->autoresponder_enabled) {
            $submission->update(['autoresponder_status' => 'skipped']);
            return false;
        }

        $emailField = (string) $form->autoresponder_email_field;
        $recipient = data_get($submission->payload, $emailField);
        if (!is_string($recipient) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $submission->update(['autoresponder_status' => 'skipped', 'autoresponder_error' => 'Geçerli bir yanıt e-posta adresi bulunamadı.']);
            return false;
        }

        $replacements = [];
        foreach (($form->fields ?? []) as $field) {
            $name = $field['name'] ?? '';
            if ($name === '') continue;
            $value = data_get($submission->payload, $name, '');
            if (is_array($value)) $value = implode(', ', array_map('strval', $value));
            $replacements['{{'.$name.'}}'] = (string) $value;
            $replacements['{{'.$field['label'].'}}'] = (string) $value;
        }
        $message = strtr((string) ($form->autoresponder_message ?: 'Form yanıtınız alındı. Teşekkür ederiz.'), $replacements);

        $submission->increment('autoresponder_attempts');
        $submission->update(['autoresponder_status' => 'sending', 'autoresponder_error' => null]);
        try {
            Mail::to($recipient)->send(new FormSubmissionMail($form, $submission, 'autoresponder', $message));
            $submission->update(['autoresponder_status' => 'sent', 'autoresponder_sent_at' => now(), 'autoresponder_error' => null]);
            return true;
        } catch (Throwable $exception) {
            $submission->update(['autoresponder_status' => 'failed', 'autoresponder_error' => mb_substr($exception->getMessage(), 0, 3000)]);
            return false;
        }
    }
}
