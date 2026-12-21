<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            
            // Temel Bilgiler
            $table->string('title'); // Sayfa Başlığı
            $table->string('slug')->unique(); // URL Yapısı (Örn: iletisim)
            $table->longText('content')->nullable(); // Sayfa İçeriği
            $table->string('featured_image')->nullable(); // Öne Çıkan Görsel
            
            // WP Mantığı: Şablon ve Durum
            $table->string('template')->default('default'); // Hangi Blade dosyası çalışacak? (default, contact, full-width)
            $table->enum('status', ['published', 'draft'])->default('published'); // Yayın Durumu
            
            // SEO Alanları (Rank Math Muadili)
            $table->string('meta_title')->nullable(); // SEO Başlığı
            $table->text('meta_description')->nullable(); // SEO Açıklaması
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
