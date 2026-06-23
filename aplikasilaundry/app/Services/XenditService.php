<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class XenditService
{
    protected ?string $secretKey;
    protected string $apiUrl = 'https://api.xendit.co/v2/invoices';

    public function __construct()
    {
        $this->secretKey = config('services.xendit.secret_key');
    }

    /**
     * Membuat Invoice Pembayaran Digital di Xendit.
     *
     * @param Order $order
     * @return array|null Kembalikan array berisi invoice_url dan id (Invoice ID) jika sukses
     */
    public function createInvoice(Order $order): ?array
    {
        if (empty($this->secretKey)) {
            Log::error('Xendit Secret Key tidak dikonfigurasi.');
            return null;
        }

        $customer = $order->customer;
        $user = $customer?->user;

        $params = [
            'external_id'          => $order->order_code . '-' . time(),
            'amount'               => (int) $order->total,
            'payer_email'          => $user?->email,
            'description'          => 'Pembayaran untuk Pesanan #' . $order->order_code,
            'success_redirect_url' => route('customer.orders.show', $order) . '?payment=success',
            'failure_redirect_url' => route('customer.orders.payment', $order),
            'customer'             => [
                'given_names'  => $user?->name ?? 'Guest',
                'mobile_number'=> $user?->phone,
                'email'        => $user?->email,
            ],
            'items' => [
                [
                    'name'     => $order->service?->service_name ?? 'Layanan Laundry',
                    'quantity' => 1,
                    'price'    => (int) $order->subtotal,
                ],
                [
                    'name'     => 'Biaya Antar-Jemput',
                    'quantity' => 1,
                    'price'    => (int) $order->delivery_fee,
                ]
            ]
        ];

        try {
            $response = Http::withBasicAuth($this->secretKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json'
                ])
                ->post($this->apiUrl, $params);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'id'          => $data['id'],
                    'invoice_url' => $data['invoice_url'],
                ];
            }

            Log::error('Xendit Create Invoice Error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('Xendit Create Invoice Exception: ' . $e->getMessage());
            return null;
        }
    }
}
