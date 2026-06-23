<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;
use App\Models\LaundryStatus;
use Illuminate\Support\Facades\DB;

test('unauthenticated request to orders endpoints returns 401', function () {
    $this->getJson('/api/orders')->assertStatus(401);
    $this->getJson('/api/orders/1')->assertStatus(401);
    $this->postJson('/api/orders', [])->assertStatus(401);
    $this->putJson('/api/orders/1', [])->assertStatus(401);
    $this->deleteJson('/api/orders/1')->assertStatus(401);
});

test('customer can list only their own orders GET /api/orders', function () {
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

    // Order for customer 1
    Order::create([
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

    // Order for customer 2
    Order::create([
        'order_code' => 'LDR-2222',
        'customer_id' => $customer2->id,
        'service_id' => $service->id,
        'weight' => 3.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer2->address,
        'subtotal' => 18000,
        'delivery_fee' => 5000,
        'total' => 23000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'postpaid',
    ]);

    $response = $this->actingAs($user1)->getJson('/api/orders');
    $response->assertStatus(200)
        ->assertJsonCount(1, 'data.orders')
        ->assertJsonPath('data.orders.0.order_code', 'LDR-1111');
});

test('admin or employee can see all orders GET /api/orders', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user1 = User::factory()->create(['role' => 'customer']);
    $customer1 = Customer::create(['user_id' => $user1->id, 'address' => 'Addr 1']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 6000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    Order::create([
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

    $response = $this->actingAs($admin)->getJson('/api/orders');
    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => [
                'orders' => [
                    '*' => [
                        'id',
                        'order_code',
                        'customer' => ['id', 'user'],
                        'service' => ['id', 'service_name'],
                        'laundry_statuses',
                        'payment'
                    ]
                ]
            ]
        ]);
});

test('customer can view their own order details but not others GET /api/orders/{id}', function () {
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

    // Can view own
    $response = $this->actingAs($user1)->getJson("/api/orders/{$order->id}");
    $response->assertStatus(200)
        ->assertJsonPath('data.order.order_code', 'LDR-1111');

    // Cannot view others
    $response2 = $this->actingAs($user2)->getJson("/api/orders/{$order->id}");
    $response2->assertStatus(403);
});

test('customer can create order and prices are automatically calculated POST /api/orders', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Addr 1']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 8000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->postJson('/api/orders', [
        'service_id' => $service->id,
        'weight' => 3.0, // 3 * 8000 = 24000 subtotal
        'pickup_date' => now()->addDay()->toDateString(),
        'address' => 'Pickup Address',
        'payment_type' => 'prepaid',
        'total_pieces' => 5,
        'items' => [
            ['item_name' => 'Kemeja', 'quantity' => 3, 'notes' => 'Warna biru'],
            ['item_name' => 'Celana Jeans', 'quantity' => 2]
        ]
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.order.subtotal', 24000)
        ->assertJsonPath('data.order.delivery_fee', 5000)
        ->assertJsonPath('data.order.total', 29000)
        ->assertJsonPath('data.order.status', 'waiting_payment'); // Initial prepaid status

    // Verify initial log was created
    $orderId = $response->json('data.order.id');
    $this->assertDatabaseHas('laundry_statuses', [
        'order_id' => $orderId,
        'process_status' => 'waiting_payment',
    ]);

    // Verify items were created
    $this->assertDatabaseHas('order_items', [
        'order_id' => $orderId,
        'item_name' => 'Celana Jeans',
        'quantity' => 2
    ]);
});

test('customer can update their own order if still pending or waiting_payment PUT /api/orders/{id}', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Addr 1']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 5000,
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
        'subtotal' => 10000,
        'delivery_fee' => 5000,
        'total' => 15000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'postpaid',
    ]);

    // Update weight (pricing should recalculate: 4.0 * 5000 = 20000 subtotal)
    $response = $this->actingAs($user)->putJson("/api/orders/{$order->id}", [
        'weight' => 4.0,
        'address' => 'New Address'
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('data.order.subtotal', 20000)
        ->assertJsonPath('data.order.total', 25000)
        ->assertJsonPath('data.order.address', 'New Address');
});

test('customer cannot update status but admin/employee can PUT /api/orders/{id}', function () {
    $customerUser = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create(['user_id' => $customerUser->id, 'address' => 'Addr 1']);

    $adminUser = User::factory()->create(['role' => 'admin']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 5000,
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
        'subtotal' => 10000,
        'delivery_fee' => 5000,
        'total' => 15000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'postpaid',
    ]);

    // Customer tries to update status to washing
    $response = $this->actingAs($customerUser)->putJson("/api/orders/{$order->id}", [
        'status' => 'washing'
    ]);
    // The request doesn't throw validation error, but status remains 'pending'
    $response->assertStatus(200)
        ->assertJsonPath('data.order.status', 'pending');

    // Admin updates status to washing
    $response2 = $this->actingAs($adminUser)->putJson("/api/orders/{$order->id}", [
        'status' => 'washing'
    ]);
    $response2->assertStatus(200)
        ->assertJsonPath('data.order.status', 'washing');

    // Verify status transition history log was added
    $this->assertDatabaseHas('laundry_statuses', [
        'order_id' => $order->id,
        'process_status' => 'washing'
    ]);
});

test('customer can cancel/delete own order but not in-progress ones DELETE /api/orders/{id}', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Addr 1']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 5000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    $pendingOrder = Order::create([
        'order_code' => 'LDR-PENDING',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 10000,
        'delivery_fee' => 5000,
        'total' => 15000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'postpaid',
    ]);

    $washingOrder = Order::create([
        'order_code' => 'LDR-WASHING',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 10000,
        'delivery_fee' => 5000,
        'total' => 15000,
        'status' => 'washing',
        'payment_status' => 'unpaid',
        'payment_type' => 'postpaid',
    ]);

    // Customer can delete pending
    $this->actingAs($user)->deleteJson("/api/orders/{$pendingOrder->id}")
        ->assertStatus(200);

    $this->assertSoftDeleted('orders', ['id' => $pendingOrder->id]);

    // Customer cannot delete washing
    $this->actingAs($user)->deleteJson("/api/orders/{$washingOrder->id}")
        ->assertStatus(403);
});
