<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LaundryStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransApiController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * POST /api/payments/midtrans/checkout
     * Melakukan checkout untuk mendapatkan Snap Token.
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

        // Request Snap Token ke Midtrans
        $snapData = $this->midtransService->getSnapToken($order);

        if (!$snapData) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung dengan layanan Midtrans. Silakan coba beberapa saat lagi.',
                'data'    => null,
            ], 502);
        }

        $referenceId = $order->order_code . '-' . time();

        // Simpan / update catatan payment
        DB::transaction(function () use ($order, $snapData, $referenceId) {
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'amount'         => $order->total,
                    'payment_method' => 'midtrans', // default placeholder sebelum callback
                    'snap_token'     => $snapData['token'],
                    'transaction_id' => $referenceId, // simpan reference ID untuk dicocokkan di callback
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
            'message' => 'Token Snap Midtrans berhasil dibuat.',
            'data'    => [
                'snap_token'         => $snapData['token'],
                'redirect_url'       => $snapData['redirect_url'],
                'order_code'         => $order->order_code,
                'payment_type'       => $order->payment_type,
                'payment_status'     => 'pending',
                'gross_amount'       => (int) $order->total,
            ],
        ], 200);
    }

    /**
     * POST /api/payments/midtrans/callback
     * Menangani callback notifikasi dari Midtrans (Webhook).
     */
    public function callback(Request $request): JsonResponse
    {
        Log::info('Midtrans Callback Payload: ', $request->all());

        $serverKey = config('services.midtrans.server_key');
        $orderIdPayload = $request->order_id;
        $statusCode = $request->status_code;
        $grossAmount = $request->gross_amount;
        $signatureKeyPayload = $request->signature_key;

        // Validasi signature key untuk keamanan
        $signatureKey = hash('sha512', $orderIdPayload . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== $signatureKeyPayload) {
            Log::warning('Midtrans Signature Mismatch. Received: ' . $signatureKeyPayload . ', Calculated: ' . $signatureKey);
            return response()->json([
                'success' => false,
                'message' => 'Tanda tangan transaksi (signature key) tidak valid.'
            ], 403);
        }

        // Ekstrak kode order dari order_id reference (Format: LDR-YYYYMMDD-XXXX-TIMESTAMP)
        $parts = explode('-', $orderIdPayload);
        // Hapus timestamp paling belakang
        array_pop($parts);
        $orderCode = implode('-', $parts);

        $order = Order::with('payment')->where('order_code', $orderCode)->first();

        if (!$order) {
            Log::error('Order not found for callback order_code: ' . $orderCode);
            return response()->json([
                'success' => false,
                'message' => 'Pesanan dengan kode tersebut tidak ditemukan.'
            ], 404);
        }

        $transactionStatus = $request->transaction_status;
        $paymentType = $request->payment_type;
        $midtransTxId = $request->transaction_id; // Midtrans Internal UUID

        $paymentStatus = 'unpaid';
        $orderPaymentStatus = 'unpaid';
        $orderStatus = $order->status;

        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            $paymentStatus = 'verified';
            $orderPaymentStatus = 'paid';

            if ($order->payment_type === 'prepaid') {
                $orderStatus = 'paid';
            } elseif ($order->payment_type === 'postpaid' && in_array($order->status, ['finished', 'ready_for_payment'])) {
                $orderStatus = 'completed';
            } else {
                $orderStatus = 'paid';
            }
        } elseif ($transactionStatus === 'pending') {
            $paymentStatus = 'pending';
            $orderPaymentStatus = 'pending';
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $paymentStatus = 'rejected';
            $orderPaymentStatus = 'failed';
            
            $orderStatus = $order->payment_type === 'prepaid' ? 'waiting_payment' : 'ready_for_payment';
        }

        DB::transaction(function () use ($order, $paymentStatus, $orderPaymentStatus, $orderStatus, $paymentType, $midtransTxId) {
            $oldOrderStatus = $order->status;

            // Update atau buat log payment
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'amount'         => $order->total,
                    'payment_method' => $paymentType,
                    'payment_status' => $paymentStatus,
                    'transaction_id' => $midtransTxId, // update dengan UUID internal Midtrans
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
                    'notes'          => 'Status transaksi diperbarui via Midtrans callback (' . $paymentStatus . ').',
                    'updated_by'     => 1, // System/Admin default
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Callback Midtrans berhasil diproses.'
        ], 200);
    }
}
