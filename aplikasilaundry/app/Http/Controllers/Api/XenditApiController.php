<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LaundryStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Services\XenditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class XenditApiController extends Controller
{
    protected XenditService $xenditService;

    public function __construct(XenditService $xenditService)
    {
        $this->xenditService = $xenditService;
    }

    /**
     * POST /api/payments/xendit/checkout
     * Melakukan checkout untuk mendapatkan Xendit Invoice URL.
     */
    public function checkout(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
        ], [
            'order_id.required' => 'ID pesanan wajib ditentukan.',
            'order_id.exists'   => 'ID pesanan tidak valid.',
        ]);

        $user = Auth::user();
        $order = Order::with('payment')->find($request->order_id);

        // Otorisasi: Customer pemilik pesanan, atau Admin/Employee
        if (!$user->isAdmin() && !$user->isEmployee()) {
            if (!$user->customer || $order->customer_id !== $user->customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk membayar pesanan ini.',
                    'data'    => null,
                ], 403);
            }
        }

        // Jika order sudah dibayar
        if (in_array($order->payment_status, ['paid', 'verified'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan ini sudah lunas/terverifikasi.',
                'data'    => null,
            ], 422);
        }

        // Request Xendit Invoice URL
        $invoiceData = $this->xenditService->createInvoice($order);

        if (!$invoiceData) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung dengan layanan Xendit. Silakan coba beberapa saat lagi.',
                'data'    => null,
            ], 502);
        }

        // Simpan / update catatan payment
        DB::transaction(function () use ($order, $invoiceData) {
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'amount'         => $order->total,
                    'payment_method' => 'xendit',
                    'transaction_id' => $invoiceData['id'], // ID invoice Xendit
                    'invoice_url'    => $invoiceData['invoice_url'],
                    'payment_status' => 'pending',
                ]
            );

            // Perbarui payment_status di tabel orders menjadi pending
            $order->update([
                'payment_status' => 'pending'
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Invoice Xendit berhasil dibuat.',
            'data'    => [
                'invoice_url'    => $invoiceData['invoice_url'],
                'invoice_id'     => $invoiceData['id'],
                'order_code'     => $order->order_code,
                'payment_status' => 'pending',
                'gross_amount'   => (int) $order->total,
            ],
        ], 200);
    }

    /**
     * POST /api/xendit/callback
     * Menangani callback notifikasi dari Xendit (Webhook).
     */
    public function callback(Request $request): JsonResponse
    {
        Log::info('Xendit Callback Payload: ', $request->all());

        $callbackTokenPayload = $request->header('x-callback-token');
        $expectedToken = config('services.xendit.callback_token');

        // Validasi callback token untuk keamanan
        if ($callbackTokenPayload !== $expectedToken) {
            Log::warning('Xendit Callback Token Mismatch. Received: ' . $callbackTokenPayload);
            return response()->json([
                'success' => false,
                'message' => 'Token callback tidak valid.'
            ], 403);
        }

        $externalId = $request->external_id;
        $status = $request->status; // PAID or EXPIRED
        $xenditInvoiceId = $request->id;
        $paymentMethod = $request->payment_method ?? 'xendit';

        // Ekstrak kode order dari external_id (Format: LDR-YYYYMMDD-XXXX-TIMESTAMP)
        $parts = explode('-', $externalId);
        // Hapus timestamp paling belakang
        array_pop($parts);
        $orderCode = implode('-', $parts);

        $order = Order::with('payment')->where('order_code', $orderCode)->first();

        if (!$order) {
            Log::error('Order not found for Xendit callback external_id: ' . $externalId);
            return response()->json([
                'success' => false,
                'message' => 'Pesanan dengan kode tersebut tidak ditemukan.'
            ], 404);
        }

        $paymentStatus = 'unpaid';
        $orderPaymentStatus = 'unpaid';
        $orderStatus = $order->status;

        if ($status === 'PAID') {
            $paymentStatus = 'verified';
            $orderPaymentStatus = 'paid';

            if ($order->payment_type === 'prepaid') {
                $orderStatus = 'paid';
            } elseif ($order->payment_type === 'postpaid' && in_array($order->status, ['finished', 'ready_for_payment'])) {
                $orderStatus = 'completed';
            } else {
                $orderStatus = 'paid';
            }
        } elseif ($status === 'EXPIRED') {
            $paymentStatus = 'rejected';
            $orderPaymentStatus = 'failed';
            
            $orderStatus = $order->payment_type === 'prepaid' ? 'waiting_payment' : 'ready_for_payment';
        } else {
            // Abaikan status lainnya
            return response()->json([
                'success' => true,
                'message' => 'Status callback diabaikan.'
            ], 200);
        }

        DB::transaction(function () use ($order, $paymentStatus, $orderPaymentStatus, $orderStatus, $paymentMethod, $xenditInvoiceId) {
            $oldOrderStatus = $order->status;

            // Update atau buat log payment
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'amount'         => $order->total,
                    'payment_method' => $paymentMethod,
                    'payment_status' => $paymentStatus,
                    'transaction_id' => $xenditInvoiceId,
                ]
            );

            // Update order
            $order->update([
                'payment_status' => $orderPaymentStatus,
                'status'         => $orderStatus,
            ]);

            // Catat log jika status order berubah
            if ($orderStatus !== $oldOrderStatus) {
                LaundryStatus::create([
                    'order_id'       => $order->id,
                    'process_status' => $orderStatus,
                    'notes'          => 'Status transaksi diperbarui via Xendit callback (' . $paymentStatus . ').',
                    'updated_by'     => 1, // System/Admin default
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Callback Xendit berhasil diproses.'
        ], 200);
    }
}
