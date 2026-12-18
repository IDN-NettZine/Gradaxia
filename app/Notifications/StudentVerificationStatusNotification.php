<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StudentVerificationStatusNotification extends Notification
{
    use Queueable;

    protected string $status;
    protected ?string $rejectionReason;

    public function __construct(string $status, ?string $rejectionReason = null)
    {
        $this->status = $status;
        $this->rejectionReason = $rejectionReason;
    }

    /**
     * Tentukan channel pengiriman notifikasi.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data yang disimpan ke database.
     */
    public function toArray(object $notifiable): array
    {
        if ($this->status === 'approved') {
            return [
                'type' => 'student_verification',
                'status' => 'approved',
                'title' => 'Verifikasi Berhasil!',
                'message' => 'Selamat! Identitas mahasiswa kamu telah berhasil diverifikasi. Sekarang kamu dapat menggunakan fitur Gradexia yang memerlukan akun terverifikasi.',
                'url' => route('account.dashboard'),
            ];
        }

        return [
            'type' => 'student_verification',
            'status' => 'rejected',
            'title' => 'Verifikasi Ditolak',
            'message' => 'Pengajuan verifikasi kamu ditolak oleh admin. Silakan periksa alasan penolakan dan perbaiki pengajuan.',
            'rejection_reason' => $this->rejectionReason,
            'url' => route('account.verification'),
        ];
    }
}
