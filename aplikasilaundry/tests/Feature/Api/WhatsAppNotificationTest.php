<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;
use App\Jobs\SendWhatsAppNotificationJob;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Http;

test('it dispatches WhatsApp job when order is created', function () {
    Queue::fake();

    $user = User::factory()->create(['phone' => '08123456789', 'role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Test Address']);
    $service = Service::create([
        'service_name' => 'Cuci Gosok',
        'description' => 'Clean',
        'price' => 5000,
        'estimated_days' => 1,
        'is_active' => true,
    ]);

    $order = Order::create([
        'order_code' => 'LDR-WA-001',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 10000,
        'delivery_fee' => 2000,
        'total' => 12000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'prepaid',
    ]);

    Queue::assertPushed(SendWhatsAppNotificationJob::class, function ($job) use ($user, $order) {
        return $job->target === '08123456789' && str_contains($job->message, 'LDR-WA-001');
    });
});

test('it dispatches WhatsApp job when status changes to received', function () {
    Queue::fake();

    $user = User::factory()->create(['phone' => '08123456789', 'role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Test Address']);
    $service = Service::create([
        'service_name' => 'Cuci Gosok',
        'description' => 'Clean',
        'price' => 5000,
        'estimated_days' => 1,
        'is_active' => true,
    ]);

    $order = Order::create([
        'order_code' => 'LDR-WA-002',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 10000,
        'delivery_fee' => 2000,
        'total' => 12000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'prepaid',
    ]);

    // Reset Queue fake for update test
    Queue::fake();

    $order->update(['status' => 'received']);

    Queue::assertPushed(SendWhatsAppNotificationJob::class, function ($job) {
        return $job->target === '08123456789' && str_contains($job->message, 'diterima');
    });
});

test('it dispatches WhatsApp job when status changes to washing, ironing, finished', function () {
    Queue::fake();

    $user = User::factory()->create(['phone' => '08123456789', 'role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Test Address']);
    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Clean',
        'price' => 5000,
        'estimated_days' => 1,
        'is_active' => true,
    ]);

    $order = Order::create([
        'order_code' => 'LDR-WA-003',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 10000,
        'delivery_fee' => 2000,
        'total' => 12000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'prepaid',
    ]);

    // Washing
    Queue::fake();
    $order->update(['status' => 'washing']);
    Queue::assertPushed(SendWhatsAppNotificationJob::class, function ($job) {
        return str_contains($job->message, 'pencucian');
    });

    // Ironing
    Queue::fake();
    $order->update(['status' => 'ironing']);
    Queue::assertPushed(SendWhatsAppNotificationJob::class, function ($job) {
        return str_contains($job->message, 'penyetrikaan');
    });

    // Finished
    Queue::fake();
    $order->update(['status' => 'finished']);
    Queue::assertPushed(SendWhatsAppNotificationJob::class, function ($job) {
        return str_contains($job->message, 'selesai diproses');
    });

    // Delivered
    Queue::fake();
    $order->update(['status' => 'delivered']);
    Queue::assertPushed(SendWhatsAppNotificationJob::class, function ($job) {
        return str_contains($job->message, 'diserahkan kepada Anda');
    });
});


test('it dispatches WhatsApp job when payment is received', function () {
    Queue::fake();

    $user = User::factory()->create(['phone' => '08123456789', 'role' => 'customer']);
    $customer = Customer::create(['user_id' => $user->id, 'address' => 'Test Address']);
    $service = Service::create([
        'service_name' => 'Cuci Kiloan',
        'description' => 'Clean',
        'price' => 5000,
        'estimated_days' => 1,
        'is_active' => true,
    ]);

    $order = Order::create([
        'order_code' => 'LDR-WA-004',
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'weight' => 2.0,
        'pickup_date' => now()->toDateString(),
        'address' => $customer->address,
        'subtotal' => 10000,
        'delivery_fee' => 2000,
        'total' => 12000,
        'status' => 'pending',
        'payment_status' => 'unpaid',
        'payment_type' => 'prepaid',
    ]);

    Queue::fake();
    $order->update(['payment_status' => 'paid']);
    Queue::assertPushed(SendWhatsAppNotificationJob::class, function ($job) {
        return str_contains($job->message, 'pembayaran') && str_contains($job->message, 'telah kami terima');
    });
});

test('FonnteService makes HTTP request to Fonnte API', function () {
    Http::fake([
        'https://api.fonnte.com/send' => Http::response([
            'status' => true,
            'detail' => 'success message sent'
        ], 200)
    ]);

    config(['services.fonnte.token' => 'test-fonnte-token']);

    $service = new \App\Services\FonnteService();
    $result = $service->sendWhatsApp('08123456789', 'Halo');

    expect($result)->toBeTrue();

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.fonnte.com/send' &&
            $request->header('Authorization')[0] === 'test-fonnte-token' &&
            $request['target'] === '08123456789' &&
            $request['message'] === 'Halo';
    });
});
