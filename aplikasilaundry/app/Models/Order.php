<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Notifications\OrderStatusUpdated;
use App\Jobs\SendWhatsAppNotificationJob;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected static function booted()
    {
        static::updated(function ($order) {
            if ($order->wasChanged('status')) {
                $newStatus = $order->status;
                $oldStatus = $order->getOriginal('status');
                if (OrderStatusUpdated::shouldNotify($newStatus, $oldStatus)) {
                    if ($order->customer && $order->customer->user) {
                        $order->customer->user->notify(new OrderStatusUpdated($order, $newStatus));
                    }
                }
            }

            $customer = $order->customer;
            $user = $customer?->user;
            $phone = $user?->phone;
            $name = $user?->name;

            if ($phone) {
                // 1. WhatsApp Notification: Perubahan Status Order
                if ($order->wasChanged('status')) {
                    $newStatus = $order->status;
                    $oldStatus = $order->getOriginal('status');

                    if ($newStatus === 'received') {
                        $message = "Halo {$name}, pesanan {$order->order_code} telah diterima oleh tim laundry kami dan akan segera diproses. - LaundryKu";
                        SendWhatsAppNotificationJob::dispatch($phone, $message);
                    } elseif ($newStatus === 'washing') {
                        $message = "Halo {$name}, pakaian Anda pada pesanan {$order->order_code} sedang dalam proses pencucian. Kami menjaga kebersihan pakaian Anda! - LaundryKu";
                        SendWhatsAppNotificationJob::dispatch($phone, $message);
                    } elseif ($newStatus === 'ironing') {
                        $message = "Halo {$name}, pakaian Anda pada pesanan {$order->order_code} sedang dalam proses penyetrikaan agar rapi sempurna. - LaundryKu";
                        SendWhatsAppNotificationJob::dispatch($phone, $message);
                    } elseif (in_array($newStatus, ['finished', 'ready_for_payment', 'completed'])) {
                        $finishedStatuses = ['finished', 'ready_for_payment', 'completed'];
                        // Hanya kirim jika sebelumnya bukan status selesai untuk mencegah duplikasi notifikasi
                        if (!in_array($oldStatus, $finishedStatuses)) {
                            $message = "Halo {$name}, pesanan laundry {$order->order_code} Anda telah selesai diproses! Silakan diambil atau tim kami akan segera mengirimkannya. - LaundryKu";
                            SendWhatsAppNotificationJob::dispatch($phone, $message);
                        }
                    } elseif ($newStatus === 'delivered') {
                        $message = "Halo {$name}, pesanan {$order->order_code} telah diserahkan kepada Anda. Terima kasih telah mempercayakan laundry kepada kami! - LaundryKu";
                        SendWhatsAppNotificationJob::dispatch($phone, $message);
                    }
                }

                // 2. WhatsApp Notification: Pembayaran diterima
                if ($order->wasChanged('payment_status')) {
                    $newPaymentStatus = $order->payment_status;
                    $oldPaymentStatus = $order->getOriginal('payment_status');

                    if (in_array($newPaymentStatus, ['paid', 'verified']) && !in_array($oldPaymentStatus, ['paid', 'verified'])) {
                        $message = "Halo {$name}, pembayaran untuk pesanan {$order->order_code} sebesar Rp " . number_format($order->total, 0, ',', '.') . " telah kami terima. Terima kasih! - LaundryKu";
                        SendWhatsAppNotificationJob::dispatch($phone, $message);
                    }
                }
            }
        });

        static::created(function ($order) {
            $newStatus = $order->status;
            if (OrderStatusUpdated::shouldNotify($newStatus)) {
                if ($order->customer && $order->customer->user) {
                    $order->customer->user->notify(new OrderStatusUpdated($order, $newStatus));
                }
            }

            // WhatsApp Notification: Order dibuat
            $customer = $order->customer;
            $user = $customer?->user;
            $phone = $user?->phone;
            $name = $user?->name;
            if ($phone) {
                $message = "Halo {$name}, pesanan laundry Anda dengan kode {$order->order_code} telah berhasil dibuat. Total biaya: Rp " . number_format($order->total, 0, ',', '.') . ". Terima kasih telah memesan! - LaundryKu";
                SendWhatsAppNotificationJob::dispatch($phone, $message);
            }
        });
    }


    protected $fillable = [
        'order_code',
        'customer_id',
        'service_id',
        'weight',
        'pickup_date',
        'address',
        'note',
        'subtotal',
        'delivery_fee',
        'total',
        'status',
        'payment_status',
        'payment_type',
        'total_pieces',
    ];

    public function isPrepaid(): bool
    {
        return $this->payment_type === 'prepaid';
    }

    public function isPostpaid(): bool
    {
        return $this->payment_type === 'postpaid';
    }

    public function canBeProcessed(): bool
    {
        if ($this->payment_type === 'postpaid') {
            return true;
        }

        if ($this->payment_type === 'prepaid') {
            return in_array($this->payment_status, ['verified', 'paid']) || 
                   ($this->payment && $this->payment->payment_status === 'verified');
        }

        return false;
    }

    public function canProceedToStatus(string $nextStatus): bool
    {
        if ($this->isPrepaid()) {
            // Prepaid: cannot start washing, ironing, finished, completed unless payment is paid/verified
            if (in_array($nextStatus, ['washing', 'ironing', 'finished', 'completed'])) {
                return $this->canBeProcessed();
            }
        } else {
            // Postpaid: cannot be completed unless payment is paid/verified
            if ($nextStatus === 'completed') {
                return in_array($this->payment_status, ['paid', 'verified']) || 
                       ($this->payment && $this->payment->payment_status === 'verified');
            }
        }
        return true;
    }

    protected $casts = [
        'weight'       => 'decimal:2',
        'pickup_date'  => 'date',
        'subtotal'     => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total'        => 'decimal:2',
        'total_pieces' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function laundryStatuses()
    {
        return $this->hasMany(LaundryStatus::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function handoverVerifications()
    {
        return $this->hasMany(HandoverVerification::class);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
