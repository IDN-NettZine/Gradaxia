<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_item_bundle_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();

            $table->foreignId('component_product_id')->nullable()->constrained('products')->nullOnDelete();

            $table->string('product_name');
            $table->string('product_image')->nullable();
            $table->unsignedInteger('quantity_per_bundle');

            $table->timestamps();

            $table->index('component_product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_bundle_items');
    }
};
