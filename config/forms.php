<?php

$recipientConfig = trim((string) env('FORMS_NOTIFICATION_EMAILS', ''));
$defaultRecipients = $recipientConfig !== ''
    ? array_values(array_filter(array_map('trim', preg_split('/[,;]+/', $recipientConfig) ?: [])))
    : ['info@akademicevre.com'];

return [
    'default_recipients' => $defaultRecipients,
    'max_upload_kb' => (int) env('FORMS_MAX_UPLOAD_KB', 10240),
    'max_upload_count' => (int) env('FORMS_MAX_UPLOAD_COUNT', 5),
];
