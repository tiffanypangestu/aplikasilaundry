<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HandoverVerification extends Model
{
    protected $fillable = [
        'order_id',
        'verified_by',
        'type',
        'expected_pieces',
        'actual_pieces',
        'is_match',
        'notes',
    ];

    protected $casts = [
        'is_match'        => 'boolean',
        'expected_pieces' => 'integer',
        'actual_pieces'   => 'integer',
    ];

    /** Relasi ke Order */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /** Pegawai yang melakukan verifikasi */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /** Label tipe dalam Bahasa Indonesia */
    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'masuk' ? 'Serah Terima Masuk' : 'Serah Terima Keluar';
    }

    /** Selisih pieces */
    public function getDifferenceAttribute(): int
    {
        return $this->actual_pieces - $this->expected_pieces;
    }
}
