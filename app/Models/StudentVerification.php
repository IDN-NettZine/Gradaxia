<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentVerification extends Model
{
    protected $fillable = [
        'user_id',
        'campus_email',
        'campus_email_verified_at',
        'ktm_path',
        'status',
        'admin_id',
        'reviewed_at',
        'rejection_reason',

        // OTP Email Verification
        'campus_email_otp_hash',
        'campus_email_otp_expires_at',
        'campus_email_otp_sent_at',
        'campus_email_otp_attempts',
    ];

    protected function casts(): array
    {
        return [
            'campus_email_verified_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'campus_email_otp_expires_at' => 'datetime',
            'campus_email_otp_sent_at' => 'datetime',
            'campus_email_otp_attempts' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
