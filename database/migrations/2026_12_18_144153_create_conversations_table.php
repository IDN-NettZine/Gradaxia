<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('buyer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('seller_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            // Snapshot produk untuk konteks percakapan
            $table->string('product_name');
            $table->string('product_image')->nullable();

            $table->timestamp('last_message_at')->nullable();

            $table->timestamps();

            // Satu percakapan per pembeli, penjual, dan produk
            $table->unique(
                ['buyer_id', 'seller_id', 'product_id'],
                'conversations_participants_product_unique'
            );

            $table->index(['buyer_id', 'last_message_at']);
            $table->index(['seller_id', 'last_message_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
