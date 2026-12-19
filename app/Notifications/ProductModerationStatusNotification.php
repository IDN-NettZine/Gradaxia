<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProductModerationStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected string $status,
        protected string $productName,
        protected ?string $rejectionReason = null
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        if ($this->status === 'approved') {
            return [
                'type' => 'product_moderation',
                'status' => 'approved',
                'title' => 'Produk Berhasil Dipublikasikan!',
                'message' => "Produk {$this->productName} telah disetujui dan sekarang tersedia di marketplace.",
                'product_name' => $this->productName,
                'url' => route('account.products.index'),
            ];
        }

        return [
            'type' => 'product_moderation',
            'status' => 'rejected',
            'title' => 'Produk Ditolak',
            'message' => "Produk {$this->productName} ditolak oleh admin. Silakan periksa alasan penolakan.",
            'product_name' => $this->productName,
            'rejection_reason' => $this->rejectionReason,
            'url' => route('account.products.index'),
        ];
    }
}