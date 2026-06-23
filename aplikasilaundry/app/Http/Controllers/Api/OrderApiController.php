<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreOrderApiRequest;
use App\Http\Requests\Api\UpdateOrderApiRequest;
use App\Http\Resources\Api\OrderResource;
use App\Models\Customer;
use App\Models\LaundryStatus;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderApiController extends Controller
{
    /**
     * GET /api/orders
     * Mengambil daftar pesanan laundry.
     * - Admin/Employee: melihat semua order dengan filter.
     * - Customer: melihat order milik sendiri saja.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Order::with(['customer.user', 'service', 'payment', 'laundryStatuses.updatedByUser']);

        if ($user->isAdmin() || $user->isEmployee()) {
            // Admin / Employee filters
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('payment_status')) {
                $query->where('payment_status', $request->payment_status);
            }
            if ($request->filled('customer_id')) {
                $query->where('customer_id', $request->customer_id);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('order_code', 'like', "%{$search}%")
                      ->orWhereHas('customer.user', function ($uq) use ($search) {
                          $uq->where('name', 'like', "%{$search}%");
                      });
                });
            }
        } else {
            // Customer can only see their own orders
            if (!$user->customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil pelanggan belum lengkap.',
                    'data'    => null,
                ], 403);
            }
            $query->where('customer_id', $user->customer->id);

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
        }

        $perPage = min((int) $request->get('per_page', 15), 100);
        $orders = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar pesanan laundry berhasil diambil.',
            'data'    => [
                'orders'     => OrderResource::collection($orders->items()),
                'pagination' => [
                    'current_page' => $orders->currentPage(),
                    'per_page'     => $orders->perPage(),
                    'total'        => $orders->total(),
                    'last_page'    => $orders->lastPage(),
                    'from'         => $orders->firstItem(),
                    'to'           => $orders->lastItem(),
                    'has_more'     => $orders->hasMorePages(),
                ],
            ],
        ], 200);
    }

    /**
     * GET /api/orders/{id}
     * Detail satu pesanan laundry.
     */
    public function show(int $id): JsonResponse
    {
        $user = Auth::user();
        $order = Order::with(['customer.user', 'service', 'payment', 'laundryStatuses.updatedByUser', 'items'])->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan laundry tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        // Otorisasi: Admin, Employee, atau pemilik pesanan
        if (!$user->isAdmin() && !$user->isEmployee()) {
            if (!$user->customer || $order->customer_id !== $user->customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melihat pesanan ini.',
                    'data'    => null,
                ], 403);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pesanan laundry berhasil diambil.',
            'data'    => [
                'order' => new OrderResource($order),
            ],
        ], 200);
    }

    /**
     * POST /api/orders
     * Membuat pesanan laundry baru.
     */
    public function store(StoreOrderApiRequest $request): JsonResponse
    {
        $user = Auth::user();
        $customerId = null;

        if ($user->isAdmin() || $user->isEmployee()) {
            $customerId = $request->customer_id;
        } else {
            if (!$user->customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Profil pelanggan belum lengkap.',
                    'data'    => null,
                ], 403);
            }
            $customerId = $user->customer->id;
        }

        $service = Service::findOrFail($request->service_id);
        $weight = (float) $request->weight;
        $subtotal = $service->price * $weight;
        $deliveryFee = 5000.00;
        $total = $subtotal + $deliveryFee;

        // Generate Order Code
        do {
            $orderCode = 'LDR-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Order::where('order_code', $orderCode)->exists());

        $initialStatus = $request->payment_type === 'prepaid' ? 'waiting_payment' : 'pending';

        $order = DB::transaction(function () use ($request, $customerId, $orderCode, $service, $weight, $subtotal, $deliveryFee, $total, $initialStatus, $user) {
            $newOrder = Order::create([
                'order_code'     => $orderCode,
                'customer_id'    => $customerId,
                'service_id'     => $service->id,
                'weight'         => $weight,
                'pickup_date'    => $request->pickup_date,
                'address'        => $request->address,
                'note'           => $request->note,
                'subtotal'       => $subtotal,
                'delivery_fee'   => $deliveryFee,
                'total'          => $total,
                'status'         => $initialStatus,
                'payment_status' => 'unpaid',
                'payment_type'   => $request->payment_type,
                'total_pieces'   => $request->total_pieces ?? 0,
            ]);

            // Save garments if present
            if ($request->filled('items') && is_array($request->items)) {
                $itemsData = [];
                foreach ($request->items as $item) {
                    if (!empty($item['item_name']) && isset($item['quantity'])) {
                        $itemsData[] = [
                            'item_name' => $item['item_name'],
                            'quantity'  => (int) $item['quantity'],
                            'notes'     => $item['notes'] ?? null,
                        ];
                    }
                }
                if (!empty($itemsData)) {
                    $newOrder->items()->createMany($itemsData);
                }
            }

            // Create initial status log
            LaundryStatus::create([
                'order_id'       => $newOrder->id,
                'process_status' => $initialStatus,
                'notes'          => 'Pesanan baru berhasil dibuat via API.',
                'updated_by'     => $user->id,
            ]);

            return $newOrder;
        });

        $order->load(['customer.user', 'service', 'payment', 'laundryStatuses.updatedByUser', 'items']);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan laundry berhasil dibuat.',
            'data'    => [
                'order' => new OrderResource($order),
            ],
        ], 201);
    }

    /**
     * PUT /api/orders/{id}
     * Memperbarui detail pesanan laundry.
     */
    public function update(UpdateOrderApiRequest $request, int $id): JsonResponse
    {
        $user = Auth::user();
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan laundry tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        // Otorisasi: Admin/Employee bisa update semua. Customer hanya bisa miliknya sendiri jika status pending/waiting_payment.
        if (!$user->isAdmin() && !$user->isEmployee()) {
            if (!$user->customer || $order->customer_id !== $user->customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk mengupdate pesanan ini.',
                    'data'    => null,
                ], 403);
            }

            if (!in_array($order->status, ['pending', 'waiting_payment'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Pesanan yang sedang diproses tidak dapat diubah.',
                    'data'    => null,
                ], 403);
            }
        }

        $originalStatus = $order->status;

        $updates = $request->only([
            'pickup_date',
            'address',
            'note',
            'total_pieces',
        ]);

        // Saring update status & payment_status jika bukan admin/employee
        if ($user->isAdmin() || $user->isEmployee()) {
            if ($request->filled('status')) {
                $updates['status'] = $request->status;
            }
            if ($request->filled('payment_status')) {
                $updates['payment_status'] = $request->payment_status;
            }
        }

        // Hitung ulang harga jika berat atau layanan diubah
        $serviceId = $request->get('service_id', $order->service_id);
        $weight = (float) $request->get('weight', $order->weight);

        if ($serviceId != $order->service_id || $weight != $order->weight) {
            $service = Service::findOrFail($serviceId);
            $subtotal = $service->price * $weight;
            $deliveryFee = 5000.00;
            $total = $subtotal + $deliveryFee;

            $updates['service_id'] = $serviceId;
            $updates['weight']     = $weight;
            $updates['subtotal']   = $subtotal;
            $updates['delivery_fee'] = $deliveryFee;
            $updates['total']      = $total;
        }

        DB::transaction(function () use ($order, $updates, $originalStatus, $user) {
            $order->update($updates);

            // Jika status dirubah, catat di laundry_statuses log
            if (isset($updates['status']) && $updates['status'] !== $originalStatus) {
                LaundryStatus::create([
                    'order_id'       => $order->id,
                    'process_status' => $updates['status'],
                    'notes'          => 'Status diperbarui via API oleh ' . $user->name,
                    'updated_by'     => $user->id,
                ]);
            }
        });

        $order->load(['customer.user', 'service', 'payment', 'laundryStatuses.updatedByUser', 'items']);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan laundry berhasil diperbarui.',
            'data'    => [
                'order' => new OrderResource($order),
            ],
        ], 200);
    }

    /**
     * DELETE /api/orders/{id}
     * Menghapus (soft delete) pesanan laundry.
     */
    public function destroy(int $id): JsonResponse
    {
        $user = Auth::user();
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan laundry tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        // Otorisasi: Admin bisa menghapus apa saja. Customer hanya bisa menghapus miliknya sendiri jika status pending/waiting_payment.
        if (!$user->isAdmin()) {
            if (!$user->customer || $order->customer_id !== $user->customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk menghapus pesanan ini.',
                    'data'    => null,
                ], 403);
            }

            if (!in_array($order->status, ['pending', 'waiting_payment'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Pesanan yang sedang diproses tidak dapat dihapus.',
                    'data'    => null,
                ], 403);
            }
        }

        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesanan laundry berhasil dihapus.',
            'data'    => null,
        ], 200);
    }

    /**
     * GET /api/orders/{id}/tracking
     * Mendapatkan informasi pelacakan status pesanan laundry.
     */
    public function tracking(int $id): JsonResponse
    {
        $user = Auth::user();
        $order = Order::with(['customer.user', 'laundryStatuses.updatedByUser'])->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan laundry tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        // Otorisasi: Admin, Employee, atau pemilik pesanan
        if (!$user->isAdmin() && !$user->isEmployee()) {
            if (!$user->customer || $order->customer_id !== $user->customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melacak pesanan ini.',
                    'data'    => null,
                ], 403);
            }
        }

        // Dapatkan data status terbaru & riwayat lengkap dari tabel laundry_statuses
        $history = $order->laundryStatuses()->latest('id')->get()->map(function ($status) {
            return [
                'id'             => $status->id,
                'process_status' => $status->process_status,
                'label'          => $status->label,
                'color'          => $status->color,
                'notes'          => $status->notes,
                'pegawai_yang_mengubah' => $status->updatedByUser ? [
                    'id'   => $status->updatedByUser->id,
                    'name' => $status->updatedByUser->name,
                    'role' => $status->updatedByUser->role,
                ] : null,
                'tanggal_update' => $status->created_at?->toIso8601String(),
            ];
        });

        $latestStatus = $history->first();

        return response()->json([
            'success' => true,
            'message' => 'Informasi pelacakan pesanan berhasil diambil.',
            'data'    => [
                'status_saat_ini'       => $order->status,
                'status_saat_ini_label' => $latestStatus['label'] ?? ucfirst(str_replace('_', ' ', $order->status)),
                'tanggal_update'        => $latestStatus['tanggal_update'] ?? $order->updated_at?->toIso8601String(),
                'pegawai_yang_mengubah' => $latestStatus['pegawai_yang_mengubah'] ?? null,
                'riwayat_status'        => $history,
            ],
        ], 200);
    }
}
