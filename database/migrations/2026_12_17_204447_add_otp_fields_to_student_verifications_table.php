<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('student_verifications', function (Blueprint $table) {
            $table->string('campus_email_otp_hash')->nullable();
            $table->timestamp('campus_email_otp_expires_at')->nullable();
            $table->timestamp('campus_email_otp_sent_at')->nullable();
            $table->unsignedTinyInteger('campus_email_otp_attempts')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('student_verifications', function (Blueprint $table) {
            $table->dropColumn([
                'campus_email_otp_hash',
                'campus_email_otp_expires_at',
                'campus_email_otp_sent_at',
                'campus_email_otp_attempts',
            ]);
        });
    }
};
