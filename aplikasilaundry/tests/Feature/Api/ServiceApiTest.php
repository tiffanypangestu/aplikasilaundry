<?php

use App\Models\User;
use App\Models\Service;

test('guest or non-admin customer can list only active services GET /api/services', function () {
    // Create 2 active services
    Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Cuci kiloan regular',
        'price' => 6000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    Service::create([
        'service_name' => 'Setrika Saja',
        'description' => 'Setrika pakaian saja',
        'price' => 4000,
        'estimated_days' => 1,
        'is_active' => true,
    ]);

    // Create 1 inactive service
    Service::create([
        'service_name' => 'Dry Clean Premium',
        'description' => 'Cuci kering kelas premium',
        'price' => 25000,
        'estimated_days' => 3,
        'is_active' => false,
    ]);

    $response = $this->getJson('/api/services');
    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'services' => [
                    '*' => [
                        'id',
                        'service_name',
                        'description',
                        'price',
                        'estimated_days',
                        'is_active',
                        'created_at',
                        'updated_at',
                    ]
                ]
            ]
        ])
        ->assertJsonCount(2, 'data.services')
        ->assertJsonPath('success', true);
});

test('admin can list all services including inactive ones GET /api/services', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Cuci kiloan regular',
        'price' => 6000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    Service::create([
        'service_name' => 'Dry Clean Premium',
        'description' => 'Cuci kering kelas premium',
        'price' => 25000,
        'estimated_days' => 3,
        'is_active' => false,
    ]);

    $response = $this->actingAs($admin)->getJson('/api/services');
    $response->assertStatus(200)
        ->assertJsonCount(2, 'data.services');
});

test('can retrieve details of a specific service GET /api/services/{id}', function () {
    $service = Service::create([
        'service_name' => 'Cuci Sepatu',
        'description' => 'Layanan pembersihan sepatu olahraga/kasual',
        'price' => 35000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    $response = $this->getJson("/api/services/{$service->id}");
    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.service.service_name', 'Cuci Sepatu')
        ->assertJsonPath('data.service.price', 35000)
        ->assertJsonPath('data.service.estimated_days', 2)
        ->assertJsonPath('data.service.is_active', true);
});

test('non-existent service GET /api/services/{id} returns 404', function () {
    $response = $this->getJson('/api/services/9999');
    $response->assertStatus(404)
        ->assertJson([
            'success' => false,
            'message' => 'Layanan laundry tidak ditemukan.',
            'data'    => null,
        ]);
});
