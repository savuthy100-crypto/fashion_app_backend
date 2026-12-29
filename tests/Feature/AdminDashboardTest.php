<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows only administrators to view the dashboard', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $this->get('/admin')
        ->assertRedirect(route('login'));

    $this->actingAs($customer)
        ->get('/admin')
        ->assertForbidden();
});

it('authenticates administrator accounts with a web session', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.test',
        'password' => 'secret-password',
        'role' => 'admin',
    ]);

    $this->get(route('login'))->assertOk();

    $this->post(route('admin.login.store'), [
        'email' => $admin->email,
        'password' => 'secret-password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin, 'web');
    $this->get(route('admin.dashboard'))->assertOk();
});

it('does not allow customer accounts to use the administrator login', function () {
    $customer = User::factory()->create([
        'email' => 'customer@example.test',
        'password' => 'secret-password',
        'role' => 'customer',
    ]);

    $this->from(route('login'))->post(route('admin.login.store'), [
        'email' => $customer->email,
        'password' => 'secret-password',
    ])->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest('web');
});

it('renders dashboard totals from current store data', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = User::factory()->create(['role' => 'customer']);
    $category = Category::create(['name' => 'Outerwear']);
    $activeProduct = Product::create([
        'category_id' => $category->id,
        'name' => 'Wool coat',
        'price' => '125.00',
        'is_active' => true,
    ]);
    Product::create([
        'category_id' => $category->id,
        'name' => 'Hidden scarf',
        'price' => '35.00',
        'is_active' => false,
    ]);
    ProductVariant::create([
        'product_id' => $activeProduct->id,
        'size' => 'M',
        'color' => 'Forest',
        'stock' => 3,
    ]);
    Order::create([
        'user_id' => $customer->id,
        'recipient_name' => 'Customer',
        'phone' => '555-0100',
        'address_line' => '1 Main Street',
        'city' => 'Example City',
        'subtotal' => '125.00',
        'delivery_fee' => '5.00',
        'total' => '130.00',
        'payment_method' => 'cod',
        'payment_status' => 'paid',
        'status' => 'delivered',
    ]);
    Order::create([
        'user_id' => $customer->id,
        'recipient_name' => 'Customer',
        'phone' => '555-0100',
        'address_line' => '1 Main Street',
        'city' => 'Example City',
        'subtotal' => '35.00',
        'delivery_fee' => '5.00',
        'total' => '40.00',
        'payment_method' => 'cod',
        'payment_status' => 'unpaid',
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('$130.00')
        ->assertSee('Active products')
        ->assertSee('3 left');
});

it('renders every administrator workspace page', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = User::factory()->create(['role' => 'customer']);
    $category = Category::create(['name' => 'Accessories']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Leather belt',
        'price' => '45.00',
    ]);
    $order = Order::create([
        'user_id' => $customer->id,
        'recipient_name' => $customer->name,
        'phone' => '555-0100',
        'address_line' => '1 Main Street',
        'city' => 'Example City',
        'subtotal' => '45.00',
        'delivery_fee' => '5.00',
        'total' => '50.00',
    ]);

    $this->actingAs($admin);

    foreach ([
        route('admin.products.index'),
        route('admin.products.create'),
        route('admin.products.show', $product),
        route('admin.products.edit', $product),
        route('admin.variants.index'),
        route('admin.categories.index'),
        route('admin.categories.create'),
        route('admin.categories.edit', $category),
        route('admin.orders.index'),
        route('admin.orders.show', $order),
        route('admin.customers.index'),
        route('admin.customers.show', $customer),
        route('admin.profile.edit'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

it('allows an administrator web session to use protected catalog APIs without a bearer token', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin, 'web')
        ->withHeader('Origin', 'http://localhost')
        ->postJson('/api/categories', ['name' => 'Accessories'])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Accessories');
});

it('denies customer web sessions access to protected catalog APIs', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer, 'web')
        ->withHeader('Origin', 'http://localhost')
        ->postJson('/api/categories', ['name' => 'Customer category'])
        ->assertForbidden();
});

it('allows administrator sessions to use the existing order workflow API', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $customer = User::factory()->create(['role' => 'customer']);
    $order = Order::create([
        'user_id' => $customer->id,
        'recipient_name' => $customer->name,
        'phone' => '555-0100',
        'address_line' => '1 Main Street',
        'city' => 'Example City',
        'subtotal' => '45.00',
        'delivery_fee' => '5.00',
        'total' => '50.00',
        'status' => 'pending',
    ]);

    $this->actingAs($admin, 'web')
        ->withHeader('Origin', 'http://localhost')
        ->patchJson('/api/admin/orders/'.$order->id.'/status', ['status' => 'confirmed'])
        ->assertOk()
        ->assertJsonPath('data.status', 'confirmed');
});

it('updates the signed-in administrator profile without allowing role changes', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->from(route('admin.profile.edit'))
        ->patch(route('admin.profile.update'), [
            'name' => 'Updated Admin',
            'email' => $admin->email,
            'role' => 'customer',
        ])
        ->assertRedirect(route('admin.profile.edit'));

    expect($admin->fresh()->name)->toBe('Updated Admin')
        ->and($admin->fresh()->role)->toBe('admin');
});
