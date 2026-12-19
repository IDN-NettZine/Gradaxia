<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();

            // Relasi ke produk
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();

            // Lokasi file gambar
            $table->string('image_path');

            // Penanda gambar utama
            $table->boolean('is_primary')->default(false);

            // Urutan tampilan gambar
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['product_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
