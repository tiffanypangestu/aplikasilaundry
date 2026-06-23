<?php

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Employee;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function createTestEntities() {
    $service = Service::create([
        'service_name' => 'Cuci Premium',
        'description' => 'Layanan cuci premium',
        'price' => 12000,
        'estimated_days' => 2,
        'is_active' => true,
    ]);

    $customerUser = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create([
        'user_id' => $customerUser->id,
        'address' => 'Jalan Kenanga No. 12',
    ]);

    $employeeUser = User::factory()->create(['role' => 'employee']);
    $employee = Employee::create([
        'user_id' => $employeeUser->id,
        'position' => 'Staff Laundry',
        'salary' => 3000000,
    ]);

    $adminUser = User::factory()->create(['role' => 'admin']);

    return [$service, $customerUser, $customer, $employeeUser, $employee, $adminUser];
}

test('Test Case 1: Prepaid laundry workflow', function () {
    Storage::fake('public');
    [$service, $customerUser, $customer, $employeeUser, $employee, $adminUser] = createTestEntities();

    // 1. Order Prepaid
    $response = $this->actingAs($customerUser)->post(route('customer.orders.store'), [
        'service_id' => $service->id,
        'weight' => 2.5,
        'pickup_date' => now()->addDays(2)->toDateString(),
        'pickup_address' => 'Jalan Kenanga No. 12',
        'payment_type' => 'prepaid',
        'total_pieces' => 6,
    ]);

    $response->assertRedirect();
    $order = Order::first();
    expect($order)->not->toBeNull();
    expect($order->status)->toBe('waiting_payment');
    expect($order->payment_status)->toBe('unpaid');
    expect($order->total_pieces)->toBe(6);

    $order->items()->createMany([
        ['item_name' => 'Kaos', 'quantity' => 3],
        ['item_name' => 'Celana', 'quantity' => 2],
        ['item_name' => 'Jaket', 'quantity' => 1],
    ]);

    expect($order->items)->toHaveCount(3);
    expect($order->items->sum('quantity'))->toBe(6);
    expect($order->items->first()->order->id)->toBe($order->id);

    // 2. Bayar
    $response = $this->actingAs($customerUser)->post(route('customer.orders.payment.store', $order), [
        'payment_method' => 'bank_transfer',
        'proof_of_payment' => UploadedFile::fake()->create('proof.jpg', 100, 'image/jpeg'),
    ]);

    $response->assertRedirect();
    $order->refresh();
    expect($order->status)->toBe('waiting_verification');
    expect($order->payment_status)->toBe('pending');
    expect($order->payment)->not->toBeNull();
    expect($order->payment->payment_status)->toBe('pending');

    // 3. Verifikasi (Approve)
    $response = $this->actingAs($adminUser)->patch(route('admin.orders.payment.verify', $order), [
        'payment_status' => 'paid',
    ]);

    $response->assertRedirect();
    $order->refresh();
    expect($order->status)->toBe('paid');
    expect($order->payment_status)->toBe('paid');
    expect($order->payment->payment_status)->toBe('verified');

    // 4. Diproses oleh Pegawai
    // Diterima
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'received',
    ]);
    $order->refresh();
    expect($order->status)->toBe('received');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'received',
    ]);

    // Dicuci
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'washing',
    ]);
    $order->refresh();
    expect($order->status)->toBe('washing');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'washing',
    ]);

    // Disetrika
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'ironing',
    ]);
    $order->refresh();
    expect($order->status)->toBe('ironing');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'ironing',
    ]);

    // 5. Selesai (Finished -> completed automatically for prepaid)
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'finished',
    ]);
    $order->refresh();
    expect($order->status)->toBe('completed');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'completed',
    ]);

    // 6. Tandai Terkirim/Diambil (Delivered)
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'delivered',
        'notes' => 'Pakaian sudah diambil oleh pelanggan.',
    ]);
    $order->refresh();
    expect($order->status)->toBe('delivered');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'delivered',
    ]);
    expect($order->laundryStatuses()->where('process_status', 'delivered')->exists())->toBeTrue();
});

test('Test Case 2: Postpaid laundry workflow', function () {
    Storage::fake('public');
    [$service, $customerUser, $customer, $employeeUser, $employee, $adminUser] = createTestEntities();

    // 1. Order Postpaid
    $response = $this->actingAs($customerUser)->post(route('customer.orders.store'), [
        'service_id' => $service->id,
        'weight' => 3.0,
        'pickup_date' => now()->addDays(2)->toDateString(),
        'pickup_address' => 'Jalan Kenanga No. 12',
        'payment_type' => 'postpaid',
        'total_pieces' => 8,
    ]);

    $response->assertRedirect();
    $order = Order::first();
    expect($order)->not->toBeNull();
    expect($order->status)->toBe('pending');
    expect($order->payment_status)->toBe('unpaid');
    expect($order->total_pieces)->toBe(8);

    $order->items()->createMany([
        ['item_name' => 'Kaos', 'quantity' => 5],
        ['item_name' => 'Celana', 'quantity' => 3],
    ]);

    expect($order->items)->toHaveCount(2);
    expect($order->items->sum('quantity'))->toBe(8);

    // 2. Diproses oleh Pegawai
    // Diterima
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'received',
    ]);
    $order->refresh();
    expect($order->status)->toBe('received');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'received',
    ]);

    // Dicuci
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'washing',
    ]);
    $order->refresh();
    expect($order->status)->toBe('washing');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'washing',
    ]);

    // Disetrika
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'ironing',
    ]);
    $order->refresh();
    expect($order->status)->toBe('ironing');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'ironing',
    ]);

    // 3. Selesai (Finished -> ready_for_payment automatically for postpaid)
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'finished',
    ]);
    $order->refresh();
    expect($order->status)->toBe('ready_for_payment');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'ready_for_payment',
    ]);

    // 4. Bayar
    $response = $this->actingAs($customerUser)->post(route('customer.orders.payment.store', $order), [
        'payment_method' => 'qris',
        'proof_of_payment' => UploadedFile::fake()->create('proof.png', 100, 'image/png'),
    ]);

    $response->assertRedirect();
    $order->refresh();
    expect($order->status)->toBe('ready_for_payment');
    expect($order->payment_status)->toBe('pending');

    // 5. Verifikasi (Approve)
    $response = $this->actingAs($adminUser)->patch(route('admin.orders.payment.verify', $order), [
        'payment_status' => 'paid',
    ]);

    $response->assertRedirect();
    $order->refresh();
    expect($order->status)->toBe('completed');
    expect($order->payment_status)->toBe('paid');

    // 6. Tandai Terkirim/Diambil (Delivered)
    $response = $this->actingAs($employeeUser)->patch(route('employee.orders.status.update', $order), [
        'status' => 'delivered',
        'notes' => 'Pakaian diantar ke alamat customer.',
    ]);
    $order->refresh();
    expect($order->status)->toBe('delivered');
    $this->assertDatabaseHas('notifications', [
        'user_id' => $customerUser->id,
        'order_id' => $order->id,
        'status' => 'delivered',
    ]);
    expect($order->laundryStatuses()->where('process_status', 'delivered')->exists())->toBeTrue();
});
