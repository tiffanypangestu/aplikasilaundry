<?php

use App\Models\User;
use App\Models\Customer;

test('unauthenticated request to customers endpoints returns 401', function () {
    $responseIndex = $this->getJson('/api/customers');
    $responseIndex->assertStatus(401)
        ->assertJson([
            'success' => false,
            'message' => 'Unauthenticated. Token tidak valid atau sudah kedaluwarsa.',
            'error'   => 'UNAUTHENTICATED',
        ]);

    $responseShow = $this->getJson('/api/customers/1');
    $responseShow->assertStatus(401);

    $responseUpdate = $this->putJson('/api/customers/1', []);
    $responseUpdate->assertStatus(401);
});

test('non-admin customer cannot access index GET /api/customers', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create([
        'user_id' => $user->id,
        'address' => 'Test Address',
    ]);

    $response = $this->actingAs($user)->getJson('/api/customers');
    $response->assertStatus(403)
        ->assertJson([
            'success' => false,
            'message' => 'Akses ditolak. Hanya Admin yang dapat melihat daftar customer.',
            'data'    => null,
        ]);
});

test('admin can access index GET /api/customers and receive standard JSON', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    
    // Create some customers
    $users = User::factory()->count(3)->create(['role' => 'customer']);
    foreach ($users as $u) {
        Customer::create([
            'user_id' => $u->id,
            'address' => 'Address ' . $u->name,
        ]);
    }

    $response = $this->actingAs($admin)->getJson('/api/customers');
    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'customers' => [
                    '*' => [
                        'id',
                        'address',
                        'created_at',
                        'updated_at',
                        'user' => [
                            'id',
                            'name',
                            'email',
                            'phone',
                            'role'
                        ]
                    ]
                ],
                'pagination' => [
                    'current_page',
                    'per_page',
                    'total',
                    'last_page',
                    'from',
                    'to',
                    'has_more'
                ]
            ]
        ])
        ->assertJsonPath('success', true);
});

test('customer can view their own details GET /api/customers/{id}', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create([
        'user_id' => $user->id,
        'address' => 'My Secret Address',
    ]);

    $response = $this->actingAs($user)->getJson("/api/customers/{$customer->id}");
    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.customer.id', $customer->id)
        ->assertJsonPath('data.customer.address', 'My Secret Address')
        ->assertJsonPath('data.customer.user.name', $user->name);
});

test('customer cannot view other customer details GET /api/customers/{id}', function () {
    $user1 = User::factory()->create(['role' => 'customer']);
    $customer1 = Customer::create([
        'user_id' => $user1->id,
        'address' => 'Customer 1 Address',
    ]);

    $user2 = User::factory()->create(['role' => 'customer']);
    $customer2 = Customer::create([
        'user_id' => $user2->id,
        'address' => 'Customer 2 Address',
    ]);

    $response = $this->actingAs($user1)->getJson("/api/customers/{$customer2->id}");
    $response->assertStatus(403)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Akses ditolak. Anda hanya dapat melihat profil sendiri.');
});

test('admin can view any customer details GET /api/customers/{id}', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create([
        'user_id' => $user->id,
        'address' => 'Customer Address',
    ]);

    $response = $this->actingAs($admin)->getJson("/api/customers/{$customer->id}");
    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.customer.id', $customer->id);
});

test('customer can update their own details PUT /api/customers/{id}', function () {
    $user = User::factory()->create(['role' => 'customer', 'name' => 'Old Name', 'phone' => '081234567890']);
    $customer = Customer::create([
        'user_id' => $user->id,
        'address' => 'Old Address',
    ]);

    $response = $this->actingAs($user)->putJson("/api/customers/{$customer->id}", [
        'name' => 'New Name',
        'phone' => '089876543210',
        'address' => 'New Address',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.customer.address', 'New Address')
        ->assertJsonPath('data.customer.user.name', 'New Name')
        ->assertJsonPath('data.customer.user.phone', '089876543210');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'New Name',
        'phone' => '089876543210',
    ]);

    $this->assertDatabaseHas('customers', [
        'id' => $customer->id,
        'address' => 'New Address',
    ]);
});

test('customer cannot update other customer details PUT /api/customers/{id}', function () {
    $user1 = User::factory()->create(['role' => 'customer']);
    $customer1 = Customer::create([
        'user_id' => $user1->id,
        'address' => 'Customer 1 Address',
    ]);

    $user2 = User::factory()->create(['role' => 'customer']);
    $customer2 = Customer::create([
        'user_id' => $user2->id,
        'address' => 'Customer 2 Address',
    ]);

    $response = $this->actingAs($user1)->putJson("/api/customers/{$customer2->id}", [
        'name' => 'Hacker Name',
    ]);

    $response->assertStatus(403);
});

test('validation errors on PUT /api/customers/{id} are returned as standard JSON 422', function () {
    $user = User::factory()->create(['role' => 'customer']);
    $customer = Customer::create([
        'user_id' => $user->id,
        'address' => 'My Address',
    ]);

    $response = $this->actingAs($user)->putJson("/api/customers/{$customer->id}", [
        'phone' => 'invalid-phone-format',
    ]);

    $response->assertStatus(422)
        ->assertJsonPath('success', false)
        ->assertJsonPath('error', 'VALIDATION_ERROR')
        ->assertJsonStructure([
            'success',
            'message',
            'error',
            'errors' => [
                'phone'
            ]
        ]);
});
