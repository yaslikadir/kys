<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormSubmission extends Model
{
    protected $fillable = [
        'managed_form_id', 'payload', 'attachments', 'status', 'admin_notes',
        'notification_status', 'notification_error', 'notification_sent_at', 'notification_attempts',
        'autoresponder_status', 'autoresponder_error', 'autoresponder_sent_at', 'autoresponder_attempts',
    ];

    protected $casts = [
        'payload' => 'array',
        'attachments' => 'array',
        'notification_sent_at' => 'datetime',
        'autoresponder_sent_at' => 'datetime',
    ];

    public function form(): BelongsTo
    {
        return $this->belongsTo(ManagedForm::class, 'managed_form_id');
    }
}
