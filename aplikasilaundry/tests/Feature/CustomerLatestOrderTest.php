<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;

test('authenticated customer with orders is redirected to the latest order detail page', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create([
        'user_id' => $user->id,
        'address' => 'Test Customer Address',
    ]);

    $service = Service::create([
        'service_name' => 'Cuci Express',
        'description' => 'Layanan cuci cepat 1 hari selesai',
        'price' => 10000,
        'estimated_days' => 1,
        'is_active' => true,
    ]);

    // Create first (older) order
    $order1 = Order::create([
        'order_code' => 'LDR-OLD123',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 20000,
        'delivery_fee' => 5000,
        'total' => 25000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
    ]);
    $order1->created_at = now()->subDays(2);
    $order1->save();

    // Create second (latest) order
    $order2 = Order::create([
        'order_code' => 'LDR-NEW456',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 3.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 30000,
        'delivery_fee' => 5000,
        'total' => 35000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
    ]);
    $order2->created_at = now();
    $order2->save();

    $response = $this->actingAs($user)->get(route('customer.orders.latest'));

    $response->assertRedirect(route('customer.orders.show', $order2));
});

test('authenticated customer with no orders is redirected to index with info message', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create([
        'user_id' => $user->id,
        'address' => 'Test Customer Address',
    ]);

    $response = $this->actingAs($user)->get(route('customer.orders.latest'));

    $response->assertRedirect(route('customer.orders.index'));
    $response->assertSessionHas('info', 'Anda belum memiliki pesanan.');
});
