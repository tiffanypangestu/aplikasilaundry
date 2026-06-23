<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;
use App\Models\LaundryStatus;

test('unauthenticated request to tracking endpoint returns 401', function () {
    $this->getJson('/api/orders/1/tracking')->assertStatus(401);
});

test('customer cannot track another customer order tracking GET /api/orders/{id}/tracking', function () {
    $user1 = User::factory()->create(['role' => 'customer']);
    $customer1 = Customer::create(['user_id' => $user1->id, 'address' => 'Addr 1']);

    $user2 = User::factory()->create(['role' => 'customer']);
    $customer2 = Customer::create(['user_id' => $user2->id, 'address' => 'Addr 2']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 6000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    $order = Order::create([
        'order_code' => 'LDR-1111',
        'customer_id' => $customer1->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer1->address,
        'subtotal' => 12000,
        'delivery_fee' => 5000,
        'total' => 17000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'postpaid',
    ]);

    $this->actingAs($user2)->getJson("/api/orders/{$order->id}/tracking")
        ->assertStatus(403);
});

test('customer can track own order and receives full history GET /api/orders/{id}/tracking', function () {
    $user = User::factory()->create(['role' => 'customer', 'name' => 'Customer Name']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Addr 1']);

    $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Name']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 6000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    $order = Order::create([
        'order_code' => 'LDR-1111',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 12000,
        'delivery_fee' => 5000,
        'total' => 17000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'postpaid',
    ]);

    // Initial status log
    LaundryStatus::create([
        'order_id' => $order->id,
        'process_status' => 'pending',
        'notes' => 'Pesanan baru dibuat.',
        'updated_by' => $user->id,
    ]);

    // Update status to washing by Admin
    LaundryStatus::create([
        'order_id' => $order->id,
        'process_status' => 'washing',
        'notes' => 'Mulai dicuci.',
        'updated_by' => $admin->id,
    ]);

    // Set order status to washing
    $order->update(['status' => 'washing']);

    $response = $this->actingAs($user)->getJson("/api/orders/{$order->id}/tracking");
    
    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'status_saat_ini',
                'status_saat_ini_label',
                'tanggal_update',
                'pegawai_yang_mengubah' => [
                    'id',
                    'name',
                    'role',
                ],
                'riwayat_status' => [
                    '*' => [
                        'id',
                        'process_status',
                        'label',
                        'color',
                        'notes',
                        'pegawai_yang_mengubah' => [
                            'id',
                            'name',
                            'role'
                        ],
                        'tanggal_update'
                    ]
                ]
            ]
        ])
        ->assertJsonPath('data.status_saat_ini', 'washing')
        ->assertJsonPath('data.pegawai_yang_mengubah.name', 'Admin Name')
        ->assertJsonCount(2, 'data.riwayat_status');
});
