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
    Schema::create('media', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Görselin orijinal veya belirlediğimiz adı
        $table->string('file_path'); // Sunucudaki yolu (Örn: uploads/media/resim.jpg)
        $table->string('mime_type')->nullable(); // jpeg, png, pdf vb.
        $table->string('size')->nullable(); // Dosya boyutu (KB/MB cinsinden göstermek için)
        $table->string('alt_text')->nullable(); // SEO için varsayılan Alt etiketi
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
