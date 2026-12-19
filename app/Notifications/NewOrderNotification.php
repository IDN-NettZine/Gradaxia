<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Order $order
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_order',
            'title' => 'Pesanan Baru Masuk!',
            'message' => "Kamu menerima pesanan baru dengan nomor {$this->order->order_number}.",
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'buyer_name' => $this->order->buyer->name,
            'total_amount' => $this->order->total_amount,
            'url' => route('account.orders.show', $this->order->id),
        ];
    }
}
