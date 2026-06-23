<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('unauthenticated request to payment endpoints returns 401', function () {
    $this->postJson('/api/payments/upload', [])->assertStatus(401);
    $this->getJson('/api/payments/1')->assertStatus(401);
});

test('customer cannot upload payment proof for other customer order POST /api/payments/upload', function () {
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

    Storage::fake('public');
    // Use fake()->create() instead of fake()->image() to bypass GD dependency
    $file = UploadedFile::fake()->create('proof.png', 100, 'image/png');

    $response = $this->actingAs($user2)->postJson('/api/payments/upload', [
        'order_id' => $order->id,
        'payment_method' => 'bank_transfer',
        'proof_of_payment' => $file
    ]);

    $response->assertStatus(403);
});

test('customer can upload payment proof for own order and it updates status POST /api/payments/upload', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Addr 1']);

    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Deskripsi Cuci Kiloan',
        'price' => 6000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    // Prepaid order (should change status to waiting_verification on payment upload)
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

    Storage::fake('public');
    // Use fake()->create() instead of fake()->image() to bypass GD dependency
    $file = UploadedFile::fake()->create('proof.png', 100, 'image/png');

    $response = $this->actingAs($user)->postJson('/api/payments/upload', [
        'order_id' => $order->id,
        'payment_method' => 'qris',
        'proof_of_payment' => $file
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.payment.payment_method', 'qris')
        ->assertJsonPath('data.payment.payment_status', 'pending');

    // Verify storage has the proof image
    $filePath = $response->json('data.payment.proof_image');
    $relativePath = str_replace(asset('storage') . '/', '', $filePath);
    Storage::disk('public')->assertExists($relativePath);

    // Verify order payment status is pending, and status is waiting_verification (for prepaid)
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'payment_status' => 'pending',
        'status' => 'waiting_verification',
    ]);

    // Verify status log was written
    $this->assertDatabaseHas('laundry_statuses', [
        'order_id' => $order->id,
        'process_status' => 'waiting_verification'
    ]);
});

test('customer can view own payment details but not others GET /api/payments/{id}', function () {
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

    $payment = Payment::create([
        'order_id' => $order->id,
        'payment_method' => 'bank_transfer',
        'amount' => 17000,
        'proof_image' => 'payment-proofs/proof_test.png',
        'payment_status' => 'pending'
    ]);

    // Customer 1 can see own
    $response = $this->actingAs($user1)->getJson("/api/payments/{$payment->id}");
    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.payment.amount', 17000);

    // Customer 2 cannot see Customer 1's payment
    $response2 = $this->actingAs($user2)->getJson("/api/payments/{$payment->id}");
    $response2->assertStatus(403);
});
