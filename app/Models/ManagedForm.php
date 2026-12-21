<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManagedForm extends Model
{
    protected $fillable = [
        'name', 'slug', 'page_title', 'description', 'success_message', 'fields',
        'notification_emails', 'notification_email_subject', 'notification_include_data',
        'autoresponder_enabled', 'autoresponder_email_field', 'autoresponder_subject',
        'autoresponder_message', 'is_active',
    ];

    protected $casts = [
        'fields' => 'array',
        'notification_emails' => 'array',
        'notification_include_data' => 'boolean',
        'autoresponder_enabled' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function submissions(): HasMany
    {
        return $this->hasMany(FormSubmission::class);
    }
}
