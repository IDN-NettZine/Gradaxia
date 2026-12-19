<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_moderation_logs', function (Blueprint $table) {
            $table->id();

            // Tetap menyimpan log meskipun produk dihapus permanen
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();

            // Snapshot nama produk
            $table->string('product_name');

            // Admin yang melakukan moderasi
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete();

            // approved atau rejected
            $table->string('action', 20);

            // Catatan atau alasan keputusan admin
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['product_id', 'created_at']);
            $table->index(['admin_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_moderation_logs');
    }
};
