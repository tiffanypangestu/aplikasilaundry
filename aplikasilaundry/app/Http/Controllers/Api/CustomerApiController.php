<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateCustomerApiRequest;
use App\Http\Resources\Api\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Hash;

/**
 * CustomerApiController
 *
 * GET  /api/v1/customers           → index()   — daftar semua customer (Admin only)
 * GET  /api/v1/customers/{id}      → show()    — detail satu customer
 * PUT  /api/v1/customers/{id}      → update()  — update profil customer
 */
class CustomerApiController extends Controller
{
    /**
     * GET /api/v1/customers
     * Daftar semua customer — khusus Admin.
     * Customer biasa hanya bisa akses profilnya sendiri via /me.
     */
    public function index(Request $request): JsonResponse
    {
        // Hanya admin
        if (! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Admin yang dapat melihat daftar customer.',
                'data'    => null,
            ], 403);
        }

        $perPage = min((int) $request->get('per_page', 15), 100); // max 100

        $customers = Customer::with('user')
            ->when($request->search, fn($q) =>
                $q->whereHas('user', fn($u) =>
                    $u->where('name', 'like', "%{$request->search}%")
                      ->orWhere('email', 'like', "%{$request->search}%")
                      ->orWhere('phone', 'like', "%{$request->search}%")
                )
            )
            ->withCount('orders')
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar customer berhasil diambil.',
            'data'    => [
                'customers'  => CustomerResource::collection($customers->items()),
                'pagination' => [
                    'current_page' => $customers->currentPage(),
                    'per_page'     => $customers->perPage(),
                    'total'        => $customers->total(),
                    'last_page'    => $customers->lastPage(),
                    'from'         => $customers->firstItem(),
                    'to'           => $customers->lastItem(),
                    'has_more'     => $customers->hasMorePages(),
                ],
            ],
        ], 200);
    }

    /**
     * GET /api/v1/customers/{id}
     * Detail satu customer.
     * - Admin bisa akses semua customer
     * - Customer hanya bisa akses profilnya sendiri
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $customer = Customer::with(['user', 'orders'])->find($id);

        if (! $customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        // Otorisasi: Admin atau customer yang bersangkutan
        if (! $request->user()->isAdmin()) {
            if (! $request->user()->isCustomer() ||
                $request->user()->customer?->id !== $customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Anda hanya dapat melihat profil sendiri.',
                    'data'    => null,
                ], 403);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail customer berhasil diambil.',
            'data'    => [
                'customer' => new CustomerResource($customer),
            ],
        ], 200);
    }

    /**
     * PUT /api/v1/customers/{id}
     * Update profil customer (name, phone, address) dan opsional ganti password.
     * - Admin bisa update semua customer
     * - Customer hanya bisa update profilnya sendiri
     * Otorisasi ditangani oleh UpdateCustomerApiRequest::authorize().
     */
    public function update(UpdateCustomerApiRequest $request, int $id): JsonResponse
    {
        $customer = Customer::with('user')->find($id);

        if (! $customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $user = $customer->user;

        // ── Update data User ───────────────────────────────────────────
        $userUpdates = array_filter([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        // ── Ganti password (opsional) ──────────────────────────────────
        if ($request->filled('new_password')) {
            if (! Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password saat ini salah.',
                    'data'    => null,
                ], 422);
            }
            $userUpdates['password'] = Hash::make($request->new_password);
        }

        if (! empty($userUpdates)) {
            $user->update($userUpdates);
        }

        // ── Update profil Customer ─────────────────────────────────────
        if ($request->filled('address')) {
            $customer->update(['address' => $request->address]);
        }

        // Refresh dari database
        $customer->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Profil customer berhasil diperbarui.',
            'data'    => [
                'customer' => new CustomerResource($customer),
            ],
        ], 200);
    }
}
