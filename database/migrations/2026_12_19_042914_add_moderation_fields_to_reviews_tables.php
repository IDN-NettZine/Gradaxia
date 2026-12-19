<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_reviews', function (Blueprint $table) {
            $table->boolean('is_hidden')->default(false);
            $table->foreignId('hidden_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('hidden_at')->nullable();
            $table->text('moderation_reason')->nullable();
        });

        Schema::table('store_reviews', function (Blueprint $table) {
            $table->boolean('is_hidden')->default(false);
            $table->foreignId('hidden_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('hidden_at')->nullable();
            $table->text('moderation_reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('store_reviews', function (Blueprint $table) {
            $table->dropForeign(['hidden_by']);

            $table->dropColumn([
                'is_hidden',
                'hidden_by',
                'hidden_at',
                'moderation_reason',
            ]);
        });

        Schema::table('product_reviews', function (Blueprint $table) {
            $table->dropForeign(['hidden_by']);

            $table->dropColumn([
                'is_hidden',
                'hidden_by',
                'hidden_at',
                'moderation_reason',
            ]);
        });
    }
};
