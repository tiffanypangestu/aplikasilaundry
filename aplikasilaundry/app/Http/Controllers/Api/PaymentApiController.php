<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UploadPaymentApiRequest;
use App\Http\Resources\Api\PaymentResource;
use App\Models\LaundryStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentApiController extends Controller
{
    /**
     * POST /api/payments/upload
     * Mengunggah bukti pembayaran untuk pesanan tertentu.
     */
    public function upload(UploadPaymentApiRequest $request): JsonResponse
    {
        $user = Auth::user();
        $order = Order::find($request->order_id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan laundry tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        // Otorisasi: Admin/Employee atau customer pemilik pesanan
        if (!$user->isAdmin() && !$user->isEmployee()) {
            if (!$user->customer || $order->customer_id !== $user->customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengunggah bukti pembayaran pesanan ini.',
                    'data'    => null,
                ], 403);
            }
        }

        // Simpan bukti ke public storage
        $existingPayment = $order->payment;
        if ($existingPayment && $existingPayment->proof_image) {
            Storage::disk('public')->delete($existingPayment->proof_image);
        }

        $file = $request->file('proof_of_payment');
        $filename = 'proof_' . $order->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $proofPath = $file->storeAs('payment-proofs', $filename, 'public');

        $payment = DB::transaction(function () use ($order, $request, $proofPath, $user) {
            // Upsert Payment
            $pay = Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'amount'         => $order->total,
                    'payment_method' => $request->payment_method,
                    'proof_image'    => $proofPath,
                    'payment_status' => 'pending',
                ]
            );

            // Update order payment status
            $orderUpdates = [
                'payment_status' => 'pending',
            ];

            // Jika prepaid, ubah status pesanan menjadi waiting_verification
            $prepaidVerificationChange = false;
            if ($order->payment_type === 'prepaid' && $order->status !== 'waiting_verification') {
                $orderUpdates['status'] = 'waiting_verification';
                $prepaidVerificationChange = true;
            }

            $order->update($orderUpdates);

            // Catat log jika status order berubah menjadi waiting_verification
            if ($prepaidVerificationChange) {
                LaundryStatus::create([
                    'order_id'       => $order->id,
                    'process_status' => 'waiting_verification',
                    'notes'          => 'Bukti pembayaran diunggah via API. Menunggu verifikasi.',
                    'updated_by'     => $user->id,
                ]);
            }

            return $pay;
        });

        $payment->load('order');

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil diunggah.',
            'data'    => [
                'payment' => new PaymentResource($payment),
            ],
        ], 200);
    }

    /**
     * GET /api/payments/{id}
     * Melihat rincian pembayaran.
     */
    public function show(int $id): JsonResponse
    {
        $user = Auth::user();
        $payment = Payment::with('order')->find($id);

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Rincian pembayaran tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        // Otorisasi: Admin/Employee atau customer pemilik pesanan terkait
        if (!$user->isAdmin() && !$user->isEmployee()) {
            if (!$user->customer || $payment->order->customer_id !== $user->customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melihat rincian pembayaran ini.',
                    'data'    => null,
                ], 403);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Rincian pembayaran berhasil diambil.',
            'data'    => [
                'payment' => new PaymentResource($payment),
            ],
        ], 200);
    }
}
