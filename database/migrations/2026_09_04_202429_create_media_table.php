<?php

// database/migrations/xxxx_xx_xx_create_media_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('file_name'); // Orjinal dosya adı
            $table->string('file_path'); // Sunucudaki yolu (örn: uploads/2026/09/image.jpg)
            $table->string('mime_type'); // image/jpeg, application/pdf vs.
            $table->unsignedBigInteger('size'); // Bayt cinsinden boyut
            
            // image_d4f325.png referansındaki SEO ve Meta alanları
            $table->string('title')->nullable();
            $table->string('alt_text')->nullable();
            $table->text('caption')->nullable();
            $table->text('description')->nullable();
            
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('media');
    }
};