<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ApiLoginRequest;
use App\Http\Requests\Api\Auth\ApiRegisterRequest;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ApiAuthController extends Controller
{
    /**
     * POST /api/login
     * Authenticate user dan kembalikan Sanctum token.
     */
    public function login(ApiLoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.',
                'data'    => null,
            ], 401);
        }

        /** @var \App\Models\User $user */
        $user  = Auth::user();
        $token = $user->createToken(
            name: 'api-token-' . $user->role,
            abilities: $this->abilitiesFor($user->role),
            expiresAt: now()->addDays(30),
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data'    => [
                'token'      => $token,
                'token_type' => 'Bearer',
                'expires_in' => 30 * 24 * 60 * 60, // 30 hari dalam detik
                'user'       => $this->userPayload($user),
            ],
        ], 200);
    }

    /**
     * POST /api/register
     * Daftarkan user baru sebagai customer dan kembalikan token.
     */
    public function register(ApiRegisterRequest $request): JsonResponse
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'role'     => 'customer',
                'password' => Hash::make($request->password),
            ]);

            Customer::create([
                'user_id' => $user->id,
                'address' => $request->address,
            ]);

            return $user;
        });

        $token = $user->createToken(
            name: 'api-token-customer',
            abilities: $this->abilitiesFor('customer'),
            expiresAt: now()->addDays(30),
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil. Selamat datang, ' . $user->name . '!',
            'data'    => [
                'token'      => $token,
                'token_type' => 'Bearer',
                'expires_in' => 30 * 24 * 60 * 60,
                'user'       => $this->userPayload($user),
            ],
        ], 201);
    }

    /**
     * POST /api/logout
     * Cabut (revoke) token yang sedang digunakan.
     * Membutuhkan: Authorization: Bearer {token}
     */
    public function logout(Request $request): JsonResponse
    {
        // Hapus hanya token yang sedang digunakan (current token)
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil. Token telah dicabut.',
            'data'    => null,
        ], 200);
    }

    /**
     * GET /api/me
     * Kembalikan data user yang sedang login (dari token).
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Data user berhasil diambil.',
            'data'    => [
                'user' => $this->userPayload($request->user()),
            ],
        ], 200);
    }

    /**
     * POST /api/refresh
     * Buat token baru dan hapus token lama (rotate token).
     */
    public function refresh(Request $request): JsonResponse
    {
        $user = $request->user();

        // Hapus token lama
        $user->currentAccessToken()->delete();

        // Buat token baru
        $token = $user->createToken(
            name: 'api-token-' . $user->role,
            abilities: $this->abilitiesFor($user->role),
            expiresAt: now()->addDays(30),
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Token berhasil diperbarui.',
            'data'    => [
                'token'      => $token,
                'token_type' => 'Bearer',
                'expires_in' => 30 * 24 * 60 * 60,
                'user'       => $this->userPayload($user),
            ],
        ], 200);
    }

    // ─────────────────────────────────────────────
    // Private Helpers
    // ─────────────────────────────────────────────

    /**
     * Kembalikan payload user yang aman untuk API response.
     */
    private function userPayload(User $user): array
    {
        $payload = [
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'phone'      => $user->phone,
            'role'       => $user->role,
            'created_at' => $user->created_at?->toIso8601String(),
        ];

        // Sertakan profil customer jika ada
        if ($user->role === 'customer' && $user->customer) {
            $payload['profile'] = [
                'customer_id' => $user->customer->id,
                'address'     => $user->customer->address,
            ];
        }

        // Sertakan data employee jika ada
        if ($user->role === 'employee' && $user->employee) {
            $payload['profile'] = [
                'employee_id' => $user->employee->id,
            ];
        }

        return $payload;
    }

    /**
     * Token abilities berdasarkan role — untuk fine-grained authorization.
     */
    private function abilitiesFor(string $role): array
    {
        return match ($role) {
            'admin'    => ['*'],                                                   // Admin: akses penuh
            'employee' => ['order:read', 'order:update-status', 'handover:write'], // Employee: terbatas
            'customer' => ['order:read', 'order:create', 'payment:write',          // Customer: terbatas
                           'notification:read', 'notification:delete'],
            default    => ['order:read'],
        };
    }
}
