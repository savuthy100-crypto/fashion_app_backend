<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows an admin to confirm payment only for a delivered COD order', function () {
    $customer = User::factory()->create(['role' => 'customer']);
    $admin = User::factory()->create(['role' => 'admin']);
    $order = Order::create([
        'user_id' => $customer->id,
        'recipient_name' => 'Customer',
        'phone' => '555-0100',
        'address_line' => '1 Main Street',
        'city' => 'Example City',
        'subtotal' => '25.00',
        'delivery_fee' => '0.00',
        'total' => '25.00',
        'status' => 'delivered',
    ]);

    $this->patchJson("/api/admin/orders/{$order->id}/payment-status", [
        'payment_status' => 'paid',
    ])->assertUnauthorized();

    $this->actingAs($admin, 'sanctum')
        ->patchJson("/api/admin/orders/{$order->id}/payment-status", [
            'payment_status' => 'paid',
        ])
        ->assertOk()
        ->assertJsonPath('data.payment_status', 'paid');

    $this->assertDatabaseHas('tb_orders', [
        'id' => $order->id,
        'payment_status' => 'paid',
    ]);

    $this->patchJson("/api/admin/orders/{$order->id}/payment-status", [
        'payment_status' => 'paid',
    ])->assertUnprocessable();
});

it('does not allow payment confirmation before delivery', function () {
    $customer = User::factory()->create(['role' => 'customer']);
    $admin = User::factory()->create(['role' => 'admin']);
    $order = Order::create([
        'user_id' => $customer->id,
        'recipient_name' => 'Customer',
        'phone' => '555-0100',
        'address_line' => '1 Main Street',
        'city' => 'Example City',
        'subtotal' => '25.00',
        'delivery_fee' => '0.00',
        'total' => '25.00',
        'status' => 'pending',
    ]);

    $this->actingAs($admin, 'sanctum')
        ->patchJson("/api/admin/orders/{$order->id}/payment-status", [
            'payment_status' => 'paid',
        ])
        ->assertUnprocessable();

    $this->assertDatabaseHas('tb_orders', [
        'id' => $order->id,
        'payment_status' => 'unpaid',
    ]);
});
