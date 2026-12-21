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
    Schema::table('menu_items', function (Blueprint $table) {
        $table->text('icon_html')->nullable()->after('title'); // Görsel (<img>) veya ikon (<i>) kodları için
        $table->string('css_class')->nullable()->after('icon_html'); // Özel CSS sınıfı için
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            //
        });
    }
};
