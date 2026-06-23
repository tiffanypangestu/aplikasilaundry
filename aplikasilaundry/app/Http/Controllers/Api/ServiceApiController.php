<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ServiceResource;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceApiController extends Controller
{
    /**
     * GET /api/services
     * Mengambil daftar layanan laundry yang aktif.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Service::query();

        // Admin bisa melihat semua, sedangkan customer/guest hanya yang aktif
        if (!$request->user() || !$request->user()->isAdmin()) {
            $query->active();
        }

        $services = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar layanan laundry berhasil diambil.',
            'data'    => [
                'services' => ServiceResource::collection($services),
            ],
        ], 200);
    }

    /**
     * GET /api/services/{id}
     * Mengambil detail satu layanan laundry.
     */
    public function show(int $id): JsonResponse
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan laundry tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail layanan laundry berhasil diambil.',
            'data'    => [
                'service' => new ServiceResource($service),
            ],
        ], 200);
    }
}
