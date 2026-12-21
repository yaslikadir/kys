<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('slides', function (Blueprint $table) {
            $table->id(); $table->foreignId('slider_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('image'); $table->string('image_path');
            $table->string('title')->nullable(); $table->text('caption')->nullable();
            $table->string('alt_text')->nullable(); $table->string('link_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0); $table->boolean('is_active')->default(true); $table->timestamps();
            $table->index(['slider_id', 'sort_order']);
        });
    }
    public function down(): void { Schema::dropIfExists('slides'); }
};
