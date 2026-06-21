<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Channels\CustomDatabaseChannel;

class PaymentVerified extends Notification
{
    use Queueable;

    protected $order;
    protected $paymentStatus;

    /**
     * Create a new notification instance.
     */
    public function __construct($order, $paymentStatus)
    {
        $this->order = $order;
        $this->paymentStatus = $paymentStatus;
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
        $title = $this->paymentStatus === 'paid' ? 'Pembayaran Diterima' : 'Pembayaran Ditolak';
        $message = $this->paymentStatus === 'paid' 
            ? "Pembayaran untuk pesanan #{$this->order->order_code} telah berhasil diverifikasi (Lunas)."
            : "Pembayaran untuk pesanan #{$this->order->order_code} ditolak. Silakan cek kembali bukti transfer Anda.";

        return [
            'title' => $title,
            'message' => $message,
        ];
    }
}
