<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * OrderResource
 *
 * @mixin \App\Models\Order
 */
class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'order_code'     => $this->order_code,
            'weight'         => (float) $this->weight,
            'pickup_date'    => $this->pickup_date?->toDateString(),
            'address'        => $this->address,
            'note'           => $this->note,
            'subtotal'       => (float) $this->subtotal,
            'delivery_fee'   => (float) $this->delivery_fee,
            'total'          => (float) $this->total,
            'status'         => $this->status,
            'payment_status' => $this->payment_status,
            'payment_type'   => $this->payment_type,
            'total_pieces'   => (int) $this->total_pieces,
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),

            // ── Relationships ───────────────────────────────────────
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'service'  => new ServiceResource($this->whenLoaded('service')),
            
            'payment' => $this->whenLoaded('payment', function () {
                if (!$this->payment) return null;
                return [
                    'id'             => $this->payment->id,
                    'payment_method' => $this->payment->payment_method,
                    'amount'         => (float) $this->payment->amount,
                    'proof_image'    => $this->payment->proof_image ? asset('storage/' . $this->payment->proof_image) : null,
                    'payment_status' => $this->payment->payment_status,
                    'created_at'     => $this->payment->created_at?->toIso8601String(),
                ];
            }),

            'laundry_statuses' => $this->whenLoaded('laundryStatuses', function () {
                return $this->laundryStatuses->map(function ($status) {
                    return [
                        'id'             => $status->id,
                        'process_status' => $status->process_status,
                        'label'          => $status->label,
                        'color'          => $status->color,
                        'notes'          => $status->notes,
                        'updated_by'     => [
                            'id'   => $status->updatedByUser?->id,
                            'name' => $status->updatedByUser?->name,
                            'role' => $status->updatedByUser?->role,
                        ],
                        'created_at'     => $status->created_at?->toIso8601String(),
                    ];
                });
            }),

            'items' => $this->whenLoaded('items', function () {
                return $this->items->map(function ($item) {
                    return [
                        'id'        => $item->id,
                        'item_name' => $item->item_name,
                        'quantity'  => (int) $item->quantity,
                        'notes'     => $item->notes,
                    ];
                });
            }),
        ];
    }
}
