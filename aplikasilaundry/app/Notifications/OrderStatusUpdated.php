<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Channels\CustomDatabaseChannel;

class OrderStatusUpdated extends Notification
{
    use Queueable;

    protected $order;
    protected $status;

    /**
     * Create a new notification instance.
     */
    public function __construct($order, $status)
    {
        $this->order = $order;
        $this->status = $status;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return [CustomDatabaseChannel::class];
    }

    /**
     * Get the custom database representation of the notification.
     */
    public function toCustomDatabase($notifiable): array
    {
        $messages = [
            'received' => "Pesanan #{$this->order->order_code} telah kami terima dan sedang mengantre untuk diproses.",
            'washing'  => "Kabar baik! Pakaian Anda dalam pesanan #{$this->order->order_code} sedang dicuci.",
            'ironing'  => "Langkah terakhir! Pakaian Anda dalam pesanan #{$this->order->order_code} sedang disetrika.",
            'finished' => "Selesai! Pesanan #{$this->order->order_code} sudah rapi dan siap untuk diambil/dikirim.",
            'delivered' => "Pesanan #{$this->order->order_code} telah diserahkan/diterima.",
        ];

        return [
            'title' => 'Update Status Pesanan: ' . ucfirst($this->status),
            'message' => $messages[$this->status] ?? "Status pesanan #{$this->order->order_code} berubah menjadi {$this->status}.",
        ];
    }
}
