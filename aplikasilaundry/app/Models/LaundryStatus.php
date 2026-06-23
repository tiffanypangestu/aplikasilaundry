<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaundryStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'process_status',
        'notes',
        'updated_by',
    ];

    /**
     * Semua kemungkinan status beserta label, warna, dan ikon.
     */
    public static function statusConfig(): array
    {
        return [
            'pending'               => ['label' => 'Pesanan Dibuat',           'color' => 'slate',   'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            'waiting_payment'       => ['label' => 'Menunggu Pembayaran',      'color' => 'amber',   'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
            'waiting_verification'  => ['label' => 'Menunggu Verifikasi',      'color' => 'amber',   'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            'paid'                  => ['label' => 'Pembayaran Diterima',      'color' => 'blue',    'icon' => 'M5 13l4 4L19 7'],
            'received'              => ['label' => 'Diterima Laundry',         'color' => 'indigo',  'icon' => 'M5 13l4 4L19 7'],
            'washing'               => ['label' => 'Sedang Dicuci',            'color' => 'blue',    'icon' => 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10'],
            'ironing'               => ['label' => 'Sedang Disetrika',         'color' => 'orange',  'icon' => 'M19 18H5a2 2 0 01-2-2V9.5a2.5 2.5 0 012.5-2.5h7.32a3 3 0 012.63 1.56l2.18 3.82A2 2 0 0118.89 15H17M13 7V5.5A1.5 1.5 0 0011.5 4h-4'],
            'finished'              => ['label' => 'Selesai Diproses',         'color' => 'teal',    'icon' => 'M5 13l4 4L19 7'],
            'ready_for_payment'     => ['label' => 'Siap — Menunggu Bayar',    'color' => 'purple',  'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
            'completed'             => ['label' => 'Selesai Transaksi',        'color' => 'emerald', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            'delivered'             => ['label' => 'Terkirim / Diambil',       'color' => 'green',   'icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4'],
            'cancelled'             => ['label' => 'Pesanan Dibatalkan',       'color' => 'rose',    'icon' => 'M6 18L18 6M6 6l12 12'],
        ];
    }

    /** Label tampilan untuk status ini */
    public function getLabelAttribute(): string
    {
        return static::statusConfig()[$this->process_status]['label']
            ?? ucfirst(str_replace('_', ' ', $this->process_status));
    }

    /** Warna Tailwind untuk status ini */
    public function getColorAttribute(): string
    {
        return static::statusConfig()[$this->process_status]['color'] ?? 'slate';
    }

    /** Path SVG icon untuk status ini */
    public function getIconPathAttribute(): string
    {
        return static::statusConfig()[$this->process_status]['icon']
            ?? 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z';
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
