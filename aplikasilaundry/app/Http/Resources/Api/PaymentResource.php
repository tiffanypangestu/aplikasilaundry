<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * PaymentResource
 *
 * @mixin \App\Models\Payment
 */
class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'order_id'       => $this->order_id,
            'payment_method' => $this->payment_method,
            'amount'         => (float) $this->amount,
            'proof_image'    => $this->proof_image ? asset('storage/' . $this->proof_image) : null,
            'payment_status' => $this->payment_status,
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),

            // Conditional Order
            'order' => $this->relationLoaded('order') ? [
                'id'           => $this->order->id,
                'order_code'   => $this->order->order_code,
                'payment_type' => $this->order->payment_type,
            ] : null,
        ];
    }
}
