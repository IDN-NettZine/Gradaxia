<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Order $order,
        protected string $status,
        protected ?string $actorName = null,
        protected ?string $reason = null
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $messages = [
            'confirmed' => [
                'title' => 'Pesanan Dikonfirmasi',
                'message' => "Pesanan {$this->order->order_number} telah dikonfirmasi oleh penjual.",
            ],
            'ready_for_meetup' => [
                'title' => 'Pesanan Siap Meetup',
                'message' => "Pesanan {$this->order->order_number} sudah siap untuk meetup.",
            ],
            'completed' => [
                'title' => 'Pesanan Selesai',
                'message' => "Pesanan {$this->order->order_number} telah selesai. Pembayaran COD dikonfirmasi.",
            ],
            'cancelled_by_buyer' => [
                'title' => 'Pesanan Dibatalkan Pembeli',
                'message' => "Pesanan {$this->order->order_number} dibatalkan oleh pembeli.",
            ],
            'cancelled_by_seller' => [
                'title' => 'Pesanan Dibatalkan Penjual',
                'message' => "Pesanan {$this->order->order_number} dibatalkan oleh penjual.",
            ],
        ];

        $content = $messages[$this->status] ?? [
            'title' => 'Pembaruan Pesanan',
            'message' => "Ada pembaruan pada pesanan {$this->order->order_number}.",
        ];

        return [
            'type' => 'order_status',
            'status' => $this->status,
            'title' => $content['title'],
            'message' => $content['message'],
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'actor_name' => $this->actorName,
            'reason' => $this->reason,
            'url' => route('account.orders.show', $this->order->id),
        ];
    }
}
