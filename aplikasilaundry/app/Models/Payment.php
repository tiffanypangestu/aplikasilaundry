<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_method',
        'amount',
        'proof_image',
        'payment_status',
        'snap_token',
        'transaction_id',
        'invoice_url',
    ];


    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function canBeProcessed(): bool
    {
        return $this->payment_status === 'verified';
    }

    public function scopeVerified($query)
    {
        return $query->where('payment_status', 'verified');
    }

    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }
}
