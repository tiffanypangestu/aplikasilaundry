<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $snapUrl;
    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key');
        $this->isProduction = config('services.midtrans.is_production');
        $this->snapUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    /**
     * Generate Snap Token untuk Order.
     */
    public function getSnapToken(Order $order): ?array
    {
        $customer = $order->customer;
        $user = $customer?->user;

        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_code . '-' . time(), // uniquely identifying attempts in sandbox
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $user?->name ?? 'Guest',
                'email'      => $user?->email,
                'phone'      => $user?->phone,
            ],
            'item_details' => [
                [
                    'id'       => 'service-' . $order->service_id,
                    'price'    => (int) $order->subtotal,
                    'quantity' => 1,
                    'name'     => $order->service?->service_name ?? 'Layanan Laundry',
                ],
                [
                    'id'       => 'delivery-fee',
                    'price'    => (int) $order->delivery_fee,
                    'quantity' => 1,
                    'name'     => 'Biaya Antar-Jemput',
                ]
            ],
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json'
                ])
                ->post($this->snapUrl, $params);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'token'        => $data['token'],
                    'redirect_url' => $data['redirect_url'],
                ];
            }

            Log::error('Midtrans Snap Error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('Midtrans Snap Exception: ' . $e->getMessage());
            return null;
        }
    }
}
