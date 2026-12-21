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
    Schema::create('menu_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
        $table->string('title'); // Örn: Hakkımızda
        $table->string('url')->nullable(); // Örn: /hakkimizda
        $table->string('target')->default('_self'); // Örn: _blank (Yeni sekme)
        $table->integer('order')->default(0); // Sıralama
        $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete(); // Alt menü (dropdown) için
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
