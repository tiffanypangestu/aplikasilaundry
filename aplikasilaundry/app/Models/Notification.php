<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'order_code',
        'status',
        'title',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Warna badge berdasarkan status laundry.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'received'          => 'blue',
            'washing'           => 'amber',
            'ironing'           => 'orange',
            'finished',
            'ready_for_payment',
            'completed'         => 'emerald',
            'delivered'         => 'green',
            default             => 'slate',
        };
    }
}
