<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Mockery\MockInterface;

test('unauthenticated checkout returns 401', function () {
    $this->postJson('/api/payments/midtrans/checkout', [])->assertStatus(401);
});

test('customer cannot checkout another customer order GET /api/payments/midtrans/checkout', function () {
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

    $response = $this->actingAs($user2)->postJson('/api/payments/midtrans/checkout', [
        'order_id' => $order->id,
    ]);

    $response->assertStatus(403);
});

test('customer can checkout own order and receive Snap Token POST /api/payments/midtrans/checkout', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Addr 1']);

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
        'status' => 'waiting_payment',
        'payment_status' => 'unpaid',
        'payment_type' => 'prepaid',
    ]);

    // Mock MidtransService
    $this->mock(MidtransService::class, function (MockInterface $mock) {
        $mock->shouldReceive('getSnapToken')
            ->once()
            ->andReturn([
                'token' => 'dummy-snap-token-1234',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/dummy-snap-token-1234'
            ]);
    });

    $response = $this->actingAs($user)->postJson('/api/payments/midtrans/checkout', [
        'order_id' => $order->id,
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.snap_token', 'dummy-snap-token-1234')
        ->assertJsonPath('data.redirect_url', 'https://app.sandbox.midtrans.com/snap/v2/vtweb/dummy-snap-token-1234')
        ->assertJsonPath('data.gross_amount', 17000);

    // Verify Payment table is populated
    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'snap_token' => 'dummy-snap-token-1234',
        'payment_status' => 'pending'
    ]);
});

test('callback webhook signature verification mismatch returns 403 POST /api/payments/midtrans/callback', function () {
    $response = $this->postJson('/api/payments/midtrans/callback', [
        'order_id' => 'LDR-1111-12345678',
        'status_code' => '200',
        'gross_amount' => '17000',
        'signature_key' => 'invalid-signature-key-goes-here',
        'transaction_status' => 'settlement',
    ]);

    $response->assertStatus(403);
});

test('callback webhook processes settlement payment successfully POST /api/payments/midtrans/callback', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Addr 1']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 6000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    $order = Order::create([
        'order_code' => 'LDR-5555',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 12000,
        'delivery_fee' => 5000,
        'total' => 17000.00,
        'status' => 'waiting_payment',
        'payment_status' => 'unpaid',
        'payment_type' => 'prepaid',
    ]);

    // Create payment stub first
    Payment::create([
        'order_id' => $order->id,
        'amount' => 17000.00,
        'payment_method' => 'midtrans',
        'payment_status' => 'pending',
        'snap_token' => 'dummy-token',
        'transaction_id' => 'LDR-5555-123456789'
    ]);

    $timestamp = '123456789';
    $serverKey = config('services.midtrans.server_key');
    $orderIdPayload = 'LDR-5555-' . $timestamp;
    $statusCode = '200';
    $grossAmount = '17000.00';
    
    // Calculate signature
    $signature = hash('sha512', $orderIdPayload . $statusCode . $grossAmount . $serverKey);

    $response = $this->postJson('/api/payments/midtrans/callback', [
        'order_id' => $orderIdPayload,
        'status_code' => $statusCode,
        'gross_amount' => $grossAmount,
        'signature_key' => $signature,
        'transaction_status' => 'settlement',
        'payment_type' => 'gopay',
        'transaction_id' => 'midtrans-internal-uuid-5555'
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true);

    // Verify DB states: order is paid, payment verified, payment method is updated
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'payment_status' => 'paid',
        'status' => 'paid'
    ]);

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'payment_method' => 'gopay',
        'payment_status' => 'verified',
        'transaction_id' => 'midtrans-internal-uuid-5555'
    ]);

    // Verify transition status log
    $this->assertDatabaseHas('laundry_statuses', [
        'order_id' => $order->id,
        'process_status' => 'paid'
    ]);
});

test('callback webhook signature verification mismatch on new endpoint returns 403 POST /api/midtrans/callback', function () {
    $response = $this->postJson('/api/midtrans/callback', [
        'order_id' => 'LDR-1111-12345678',
        'status_code' => '200',
        'gross_amount' => '17000',
        'signature_key' => 'invalid-signature-key-goes-here',
        'transaction_status' => 'settlement',
    ]);

    $response->assertStatus(403);
});

test('callback webhook processes settlement payment successfully on new endpoint POST /api/midtrans/callback', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Addr 1']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 6000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    $order = Order::create([
        'order_code' => 'LDR-6666',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 12000,
        'delivery_fee' => 5000,
        'total' => 17000.00,
        'status' => 'waiting_payment',
        'payment_status' => 'unpaid',
        'payment_type' => 'prepaid',
    ]);

    // Create payment stub first
    Payment::create([
        'order_id' => $order->id,
        'amount' => 17000.00,
        'payment_method' => 'midtrans',
        'payment_status' => 'pending',
        'snap_token' => 'dummy-token',
        'transaction_id' => 'LDR-6666-123456789'
    ]);

    $timestamp = '123456789';
    $serverKey = config('services.midtrans.server_key');
    $orderIdPayload = 'LDR-6666-' . $timestamp;
    $statusCode = '200';
    $grossAmount = '17000.00';
    
    // Calculate signature
    $signature = hash('sha512', $orderIdPayload . $statusCode . $grossAmount . $serverKey);

    $response = $this->postJson('/api/midtrans/callback', [
        'order_id' => $orderIdPayload,
        'status_code' => $statusCode,
        'gross_amount' => $grossAmount,
        'signature_key' => $signature,
        'transaction_status' => 'settlement',
        'payment_type' => 'gopay',
        'transaction_id' => 'midtrans-internal-uuid-6666'
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true);

    // Verify DB states: order is paid, payment verified, payment method is updated
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'payment_status' => 'paid',
        'status' => 'paid'
    ]);

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'payment_method' => 'gopay',
        'payment_status' => 'verified',
        'transaction_id' => 'midtrans-internal-uuid-6666'
    ]);
});

test('callback webhook processes failed payment (expire) successfully on new endpoint POST /api/midtrans/callback', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Addr 1']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 6000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    $order = Order::create([
        'order_code' => 'LDR-7777',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 12000,
        'delivery_fee' => 5000,
        'total' => 17000.00,
        'status' => 'waiting_payment',
        'payment_status' => 'unpaid',
        'payment_type' => 'prepaid',
    ]);

    // Create payment stub first
    Payment::create([
        'order_id' => $order->id,
        'amount' => 17000.00,
        'payment_method' => 'midtrans',
        'payment_status' => 'pending',
        'snap_token' => 'dummy-token',
        'transaction_id' => 'LDR-7777-123456789'
    ]);

    $timestamp = '123456789';
    $serverKey = config('services.midtrans.server_key');
    $orderIdPayload = 'LDR-7777-' . $timestamp;
    $statusCode = '407'; // Let's say code is something else or same
    $grossAmount = '17000.00';
    
    // Calculate signature
    $signature = hash('sha512', $orderIdPayload . $statusCode . $grossAmount . $serverKey);

    $response = $this->postJson('/api/midtrans/callback', [
        'order_id' => $orderIdPayload,
        'status_code' => $statusCode,
        'gross_amount' => $grossAmount,
        'signature_key' => $signature,
        'transaction_status' => 'expire',
        'payment_type' => 'qris',
        'transaction_id' => 'midtrans-internal-uuid-7777'
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true);

    // Verify DB states: payment status is rejected, order payment status is failed
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'payment_status' => 'failed',
        'status' => 'waiting_payment'
    ]);

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'payment_method' => 'qris',
        'payment_status' => 'rejected',
        'transaction_id' => 'midtrans-internal-uuid-7777'
    ]);
});
