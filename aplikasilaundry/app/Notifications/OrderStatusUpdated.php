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
    public static function shouldNotify(string $status, ?string $oldStatus = null): bool
    {
        $validStatuses = ['received', 'washing', 'ironing', 'finished', 'ready_for_payment', 'completed', 'delivered'];
        if (!in_array($status, $validStatuses)) {
            return false;
        }

        // Avoid duplicate notification when transitioning between finished states (e.g. ready_for_payment to completed)
        if ($oldStatus && in_array($oldStatus, ['ready_for_payment', 'finished']) && $status === 'completed') {
            return false;
        }

        return true;
    }

    public function via($notifiable): array
    {
        return [CustomDatabaseChannel::class];
    }

    /**
     * Get the custom database representation of the notification.
     */
    public function toCustomDatabase($notifiable): array
    {
        $isPostpaidUnpaid = $this->order->isPostpaid() && $this->order->payment_status !== 'paid';

        // Map status ke label yang customer-facing (5 tahap utama)
        $titleMap = [
            'received'          => '📦 Pesanan Diterima',
            'washing'           => '🫧 Sedang Dicuci',
            'ironing'           => '👔 Sedang Disetrika',
            'finished'          => '✅ Laundry Selesai',
            'ready_for_payment' => '✅ Laundry Selesai – Siap Dibayar',
            'completed'         => '✅ Laundry Selesai',
            'delivered'         => '🎉 Pesanan Dikirim',
        ];

        $messages = [
            'received'          => "Hore! Pesanan #{$this->order->order_code} telah kami terima. Tim kami segera memproses laundry Anda.",
            'washing'           => "Pesanan #{$this->order->order_code} kini sedang dalam proses pencucian. Kami menjaga kebersihan terbaik untuk pakaian Anda! 🧺",
            'ironing'           => "Hampir selesai! Pakaian dari pesanan #{$this->order->order_code} sedang disetrika agar rapi sempurna.",
            'finished'          => $isPostpaidUnpaid
                ? "Pesanan #{$this->order->order_code} telah selesai dan siap dikirim. Silakan lakukan pembayaran sebesar Rp " . number_format($this->order->total, 0, ',', '.') . " untuk menyelesaikan transaksi."
                : "Pesanan #{$this->order->order_code} telah selesai dan siap untuk diambil atau dikirim kepada Anda! 🎁",
            'ready_for_payment' => "Pesanan #{$this->order->order_code} telah selesai! Silakan lakukan pembayaran sebesar Rp " . number_format($this->order->total, 0, ',', '.') . " untuk menyelesaikan transaksi.",
            'completed'         => "Pesanan #{$this->order->order_code} telah selesai dan siap untuk dikirim/diambil!",
            'delivered'         => "Pesanan #{$this->order->order_code} telah diserahkan kepada Anda. Terima kasih telah mempercayakan laundry kepada kami! 💙",
        ];

        return [
            'title'   => $titleMap[$this->status] ?? "Update Status Pesanan #{$this->order->order_code}",
            'message' => $messages[$this->status] ?? "Status pesanan #{$this->order->order_code} berubah menjadi {$this->status}.",
            'order_id' => $this->order->id,
            'order_code' => $this->order->order_code,
            'status'  => $this->status,
        ];
    }
}
