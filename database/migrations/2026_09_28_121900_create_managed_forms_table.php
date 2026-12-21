<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('managed_forms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('slug', 180)->unique();
            $table->string('page_title', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('success_message')->nullable();
            $table->json('fields');
            $table->json('notification_emails')->nullable();
            $table->string('notification_email_subject', 255)->nullable();
            $table->boolean('notification_include_data')->default(false);
            $table->boolean('autoresponder_enabled')->default(false);
            $table->string('autoresponder_email_field', 80)->nullable();
            $table->string('autoresponder_subject', 255)->nullable();
            $table->text('autoresponder_message')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('managed_forms');
    }
};
