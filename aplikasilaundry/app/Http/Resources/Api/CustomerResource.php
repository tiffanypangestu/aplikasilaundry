<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * CustomerResource — transforms Customer model ke JSON API response.
 *
 * @mixin \App\Models\Customer
 */
class CustomerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'address'    => $this->address,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),

            // ── Relasi User (selalu disertakan) ─────────────────────
            'user' => [
                'id'    => $this->user?->id,
                'name'  => $this->user?->name,
                'email' => $this->user?->email,
                'phone' => $this->user?->phone,
                'role'  => $this->user?->role,
            ],

            // ── Statistik Order (conditional — hanya jika di-load) ──
            'orders_count' => $this->whenLoaded('orders', fn() => $this->orders->count()),
        ];
    }
}
