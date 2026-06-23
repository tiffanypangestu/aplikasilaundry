<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;
use App\Models\Payment;
use App\Services\XenditService;
use Mockery\MockInterface;
use Illuminate\Support\Facades\Http;

test('unauthenticated xendit checkout returns 401', function () {
    $this->postJson('/api/payments/xendit/checkout', [])->assertStatus(401);
});

test('customer cannot checkout another customer order via xendit', function () {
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
        'order_code' => 'LDR-XND-001',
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

    $response = $this->actingAs($user2)->postJson('/api/payments/xendit/checkout', [
        'order_id' => $order->id,
    ]);

    $response->assertStatus(403);
});

test('customer can checkout own order and receive Xendit Invoice URL', function () {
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
        'order_code' => 'LDR-XND-002',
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

    // Mock XenditService
    $this->mock(XenditService::class, function (MockInterface $mock) {
        $mock->shouldReceive('createInvoice')
            ->once()
            ->andReturn([
                'id' => 'xendit-invoice-id-123',
                'invoice_url' => 'https://checkout.xendit.co/web/invoices/xendit-invoice-id-123'
            ]);
    });

    $response = $this->actingAs($user)->postJson('/api/payments/xendit/checkout', [
        'order_id' => $order->id,
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.invoice_url', 'https://checkout.xendit.co/web/invoices/xendit-invoice-id-123')
        ->assertJsonPath('data.invoice_id', 'xendit-invoice-id-123')
        ->assertJsonPath('data.gross_amount', 17000);

    // Verify DB
    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'payment_method' => 'xendit',
        'invoice_url' => 'https://checkout.xendit.co/web/invoices/xendit-invoice-id-123',
        'payment_status' => 'pending'
    ]);
});

test('xendit webhook signature validation mismatch returns 403', function () {
    config(['services.xendit.callback_token' => 'my-secure-token']);

    $response = $this->withHeaders([
        'x-callback-token' => 'invalid-token-here'
    ])->postJson('/api/xendit/callback', [
        'external_id' => 'LDR-XND-002-123456',
        'status' => 'PAID',
        'id' => 'xendit-invoice-id-123',
    ]);

    $response->assertStatus(403);
});

test('xendit webhook processes paid settlement successfully', function () {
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
        'order_code' => 'LDR-XND-003',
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

    Payment::create([
        'order_id' => $order->id,
        'amount' => 17000,
        'payment_method' => 'xendit',
        'payment_status' => 'pending',
        'invoice_url' => 'https://checkout.xendit.co/web/invoices/xendit-invoice-id-123',
        'transaction_id' => 'xendit-invoice-id-123'
    ]);

    config(['services.xendit.callback_token' => 'my-secure-token']);

    $response = $this->withHeaders([
        'x-callback-token' => 'my-secure-token'
    ])->postJson('/api/xendit/callback', [
        'external_id' => 'LDR-XND-003-123456',
        'status' => 'PAID',
        'id' => 'xendit-invoice-id-123',
        'payment_method' => 'EWALLET'
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true);

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'payment_status' => 'paid',
        'status' => 'paid'
    ]);

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'payment_method' => 'EWALLET',
        'payment_status' => 'verified',
        'transaction_id' => 'xendit-invoice-id-123'
    ]);
});

test('xendit webhook processes expired status successfully', function () {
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
        'order_code' => 'LDR-XND-005',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 12000,
        'delivery_fee' => 5000,
        'total' => 17000,
        'status' => 'waiting_payment',
        'payment_status' => 'pending',
        'payment_type' => 'prepaid',
    ]);

    Payment::create([
        'order_id' => $order->id,
        'amount' => 17000,
        'payment_method' => 'xendit',
        'payment_status' => 'pending',
        'invoice_url' => 'https://checkout.xendit.co/web/invoices/xendit-invoice-id-123',
        'transaction_id' => 'xendit-invoice-id-123'
    ]);

    config(['services.xendit.callback_token' => 'my-secure-token']);

    $response = $this->withHeaders([
        'x-callback-token' => 'my-secure-token'
    ])->postJson('/api/xendit/callback', [
        'external_id' => 'LDR-XND-005-123456',
        'status' => 'EXPIRED',
        'id' => 'xendit-invoice-id-123',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true);

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'payment_status' => 'failed',
        'status' => 'waiting_payment'
    ]);

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'payment_status' => 'rejected',
        'transaction_id' => 'xendit-invoice-id-123'
    ]);
});

test('XenditService hits Xendit API successfully', function () {
    Http::fake([
        'https://api.xendit.co/v2/invoices' => Http::response([
            'id' => 'xendit-invoice-id-123',
            'invoice_url' => 'https://checkout.xendit.co/web/invoices/xendit-invoice-id-123'
        ], 200)
    ]);

    config(['services.xendit.secret_key' => 'my-test-secret-key']);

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
        'order_code' => 'LDR-XND-004',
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

    $xenditService = new XenditService();
    $result = $xenditService->createInvoice($order);

    expect($result)->toBeArray()
        ->toHaveKey('id', 'xendit-invoice-id-123')
        ->toHaveKey('invoice_url', 'https://checkout.xendit.co/web/invoices/xendit-invoice-id-123');

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.xendit.co/v2/invoices' &&
            $request->header('Authorization')[0] === 'Basic bXktdGVzdC1zZWNyZXQta2V5Og=='; // base64 encoded my-test-secret-key:
    });
});
