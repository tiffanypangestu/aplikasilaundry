<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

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
    ];

    protected $casts = [
        'weight'       => 'decimal:2',
        'pickup_date'  => 'date',
        'subtotal'     => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total'        => 'decimal:2',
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

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
