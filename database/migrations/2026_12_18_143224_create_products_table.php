<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relasi utama
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();

            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();

            // Informasi produk
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Jenis produk: barang atau jasa
            $table->string('type', 20)->default('goods');

            // Harga dan persediaan
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('stock')->nullable();

            // Kondisi hanya untuk barang
            $table->string('condition', 20)->nullable();

            // Status moderasi produk
            $table->string('status', 20)->default('draft');
            $table->text('rejection_reason')->nullable();

            // Waktu publikasi
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index untuk pencarian dan filter
            $table->index('type');
            $table->index('status');
            $table->index(['status', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
