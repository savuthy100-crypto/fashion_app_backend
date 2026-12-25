<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('rejects inactive products when adding them to a cart', function () {
    $customer = User::factory()->create(['role' => 'customer']);
    $category = Category::create(['name' => 'Clearance']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Unavailable Shirt',
        'price' => '10.00',
        'is_active' => false,
    ]);
    $variant = ProductVariant::create([
        'product_id' => $product->id,
        'size' => 'M',
        'color' => 'Black',
        'stock' => 5,
    ]);

    $this->actingAs($customer, 'sanctum')
        ->postJson('/api/cart/items', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ])
        ->assertUnprocessable();

    $this->assertDatabaseCount('tb_cart_items', 0);
});

it('uses exact minor-unit arithmetic for cart and checkout totals', function () {
    $customer = User::factory()->create(['role' => 'customer']);
    $category = Category::create(['name' => 'Basics']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Cotton Shirt',
        'price' => '19.99',
        'is_active' => true,
    ]);
    $variant = ProductVariant::create([
        'product_id' => $product->id,
        'size' => 'M',
        'color' => 'Blue',
        'stock' => 10,
    ]);
    $address = $customer->addresses()->create([
        'recipient_name' => 'Customer',
        'phone' => '555-0100',
        'address_line' => '1 Main Street',
        'city' => 'Example City',
        'is_default' => true,
    ]);
    $cart = Cart::create(['user_id' => $customer->id]);
    CartItem::create([
        'cart_id' => $cart->id,
        'product_variant_id' => $variant->id,
        'quantity' => 3,
    ]);

    $this->actingAs($customer, 'sanctum')
        ->getJson('/api/cart')
        ->assertOk()
        ->assertJsonPath('subtotal', '59.97');

    $this->postJson('/api/checkout', ['address_id' => $address->id])
        ->assertCreated()
        ->assertJsonPath('data.subtotal', '59.97')
        ->assertJsonPath('data.total', '59.97');

    $this->assertDatabaseHas('tb_orders', [
        'user_id' => $customer->id,
        'subtotal' => '59.97',
        'total' => '59.97',
    ]);
    $this->assertDatabaseHas('tb_order_items', [
        'product_name' => 'Cotton Shirt',
        'unit_price' => '19.99',
        'quantity' => 3,
        'line_total' => '59.97',
    ]);
    $this->assertDatabaseHas('tb_product_variants', [
        'id' => $variant->id,
        'stock' => 7,
    ]);
    $this->assertDatabaseCount('tb_cart_items', 0);
});
