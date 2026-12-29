<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows valid status update controls for non-terminal orders in the order list', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = User::factory()->create(['role' => 'customer']);
    $pendingOrder = Order::create([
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
    $deliveredOrder = Order::create([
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

    $this->actingAs($admin)
        ->get(route('admin.orders.index'))
        ->assertOk()
        ->assertSee('data-order-row="'.route('admin.orders.show', $pendingOrder).'"', false)
        ->assertSee('data-order-status', false)
        ->assertSee('order-status-'.$pendingOrder->id, false)
        ->assertSee('value="confirmed"', false)
        ->assertSee('value="cancelled"', false)
        ->assertDontSee('order-status-'.$deliveredOrder->id, false);

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('data-order-row="'.route('admin.orders.show', $pendingOrder).'"', false);
});
