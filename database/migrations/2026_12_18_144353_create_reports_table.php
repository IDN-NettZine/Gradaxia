<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // Mahasiswa yang membuat laporan
            $table->foreignId('reporter_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Target laporan
            $table->string('reportable_type', 30);
            $table->unsignedBigInteger('reportable_id');

            // Alasan laporan
            $table->string('reason', 100);
            $table->text('description')->nullable();

            // Status penanganan laporan
            $table->string('status', 20)->default('pending');

            // Admin yang menangani laporan
            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index(['reportable_type', 'reportable_id']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
