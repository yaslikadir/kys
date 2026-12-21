<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('form_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('managed_form_id')->constrained('managed_forms')->restrictOnDelete();
            $table->json('payload');
            $table->json('attachments')->nullable();
            $table->string('status', 24)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('notification_status', 24)->default('pending')->index();
            $table->text('notification_error')->nullable();
            $table->timestamp('notification_sent_at')->nullable();
            $table->unsignedSmallInteger('notification_attempts')->default(0);
            $table->string('autoresponder_status', 24)->default('skipped')->index();
            $table->text('autoresponder_error')->nullable();
            $table->timestamp('autoresponder_sent_at')->nullable();
            $table->unsignedSmallInteger('autoresponder_attempts')->default(0);
            $table->timestamps();
            $table->index(['managed_form_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_submissions');
    }
};
