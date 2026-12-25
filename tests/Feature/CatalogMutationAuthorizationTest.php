<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('denies guests and customers access to catalog mutations', function () {
    $category = Category::create(['name' => 'Tops']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Cotton Shirt',
        'price' => '19.99',
    ]);

    $this->postJson('/api/categories', ['name' => 'Shoes'])->assertUnauthorized();
    $this->postJson('/api/products', [
        'category_id' => $category->id,
        'name' => 'Jacket',
        'price' => '29.99',
    ])->assertUnauthorized();
    $this->postJson("/api/products/{$product->id}/variants", [
        'size' => 'M',
        'color' => 'Black',
        'stock' => 5,
    ])->assertUnauthorized();

    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer, 'sanctum')
        ->postJson('/api/categories', ['name' => 'Shoes'])
        ->assertForbidden();
    $this->postJson('/api/products', [
        'category_id' => $category->id,
        'name' => 'Jacket',
        'price' => '29.99',
    ])->assertForbidden();
    $this->postJson("/api/products/{$product->id}/variants", [
        'size' => 'M',
        'color' => 'Black',
        'stock' => 5,
    ])->assertForbidden();
});

it('allows admins to create catalog records', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $categoryResponse = $this->actingAs($admin, 'sanctum')
        ->postJson('/api/categories', ['name' => 'Shoes'])
        ->assertCreated();

    $categoryId = $categoryResponse->json('data.id');

    $productResponse = $this->postJson('/api/products', [
        'category_id' => $categoryId,
        'name' => 'Leather Boot',
        'price' => '79.90',
    ])->assertCreated();

    $this->postJson("/api/products/{$productResponse->json('data.id')}/variants", [
        'size' => '42',
        'color' => 'Brown',
        'stock' => 3,
    ])->assertCreated();

    $this->assertDatabaseHas('tb_product_variants', [
        'product_id' => $productResponse->json('data.id'),
        'size' => '42',
        'color' => 'Brown',
        'stock' => 3,
    ]);
});

it('rejects variant sizes longer than the database column supports', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Tops']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Cotton Shirt',
        'price' => '19.99',
    ]);

    $this->actingAs($admin, 'sanctum')
        ->postJson("/api/products/{$product->id}/variants", [
            'size' => str_repeat('L', 21),
            'color' => 'Black',
            'stock' => 5,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('size');

    $this->assertDatabaseCount('tb_product_variants', 0);

    $variant = $product->variants()->create([
        'size' => 'M',
        'color' => 'Black',
        'stock' => 5,
    ]);

    $this->putJson("/api/products/{$product->id}/variants/{$variant->id}", [
        'size' => str_repeat('L', 21),
        'color' => 'Black',
        'stock' => 8,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('size');

    expect($variant->fresh()->size)->toBe('M');
});
