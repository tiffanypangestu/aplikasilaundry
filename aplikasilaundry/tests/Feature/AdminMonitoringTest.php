<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMonitoringTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $customerUser;
    private Service $service;
    private Order $order1;
    private Order $order2;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup entities
        $this->adminUser = User::factory()->create(['role' => 'admin']);
        $this->customerUser = User::factory()->create(['role' => 'customer']);
        $customer = Customer::create([
            'user_id' => $this->customerUser->id,
            'address' => 'Jalan Kenanga No. 12',
        ]);

        $this->service = Service::create([
            'service_name' => 'Cuci Premium',
            'description' => 'Layanan cuci premium',
            'price' => 12000,
            'estimated_days' => 2,
            'is_active' => true,
        ]);

        // Order 1: washing status
        $this->order1 = Order::create([
            'order_code' => 'ORD-TEST01',
            'customer_id' => $customer->id,
            'service_id' => $this->service->id,
            'weight' => 2.5,
            'pickup_date' => now()->addDays(2)->toDateString(),
            'address' => 'Jalan Kenanga No. 12',
            'note' => 'Notes 1',
            'subtotal' => 30000,
            'delivery_fee' => 0,
            'total' => 30000,
            'status' => 'washing',
            'payment_status' => 'paid',
            'payment_type' => 'prepaid',
        ]);

        // Order 2: waiting_payment status
        $this->order2 = Order::create([
            'order_code' => 'ORD-TEST02',
            'customer_id' => $customer->id,
            'service_id' => $this->service->id,
            'weight' => 3.0,
            'pickup_date' => now()->addDays(2)->toDateString(),
            'address' => 'Jalan Kenanga No. 12',
            'note' => 'Notes 2',
            'subtotal' => 36000,
            'delivery_fee' => 5000,
            'total' => 41000,
            'status' => 'waiting_payment',
            'payment_status' => 'unpaid',
            'payment_type' => 'postpaid',
        ]);
    }

    public function test_admin_can_access_laundry_monitoring_page(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.orders.monitoring'));

        $response->assertStatus(200);
        $response->assertSee('Monitoring Laundry');
        $response->assertSee('ORD-TEST01');
        $response->assertSee('ORD-TEST02');
    }

    public function test_admin_can_filter_laundry_monitoring_by_status(): void
    {
        // Filter: washing
        $response = $this->actingAs($this->adminUser)->get(route('admin.orders.monitoring', ['status_filter' => 'washing']));
        $response->assertStatus(200);
        $response->assertSee('ORD-TEST01');
        $response->assertDontSee('ORD-TEST02');

        // Filter: waiting_payment
        $response = $this->actingAs($this->adminUser)->get(route('admin.orders.monitoring', ['status_filter' => 'waiting_payment']));
        $response->assertStatus(200);
        $response->assertDontSee('ORD-TEST01');
        $response->assertSee('ORD-TEST02');
    }

    public function test_non_admin_cannot_access_laundry_monitoring_page(): void
    {
        $response = $this->actingAs($this->customerUser)->get(route('admin.orders.monitoring'));
        $response->assertStatus(403);
    }
}
