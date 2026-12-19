<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Pembeli dan toko
            $table->foreignId('buyer_id')->constrained('users')->restrictOnDelete();

            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();

            // Nomor transaksi
            $table->string('order_number')->unique();

            // Total transaksi
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total_amount', 12, 2);

            // Status pesanan
            $table->string('status', 30)->default('pending');

            // Pertemuan COD
            $table->string('meetup_location');
            $table->dateTime('meetup_at');
            $table->text('meetup_notes')->nullable();

            // Informasi pembatalan
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->restrictOnDelete();

            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();

            $table->index(['buyer_id', 'status']);
            $table->index(['store_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
