<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists variants across products and filters by product', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = Category::create(['name' => 'Outerwear']);
    $jacket = Product::create([
        'category_id' => $category->id,
        'name' => 'Denim jacket',
        'price' => '59.00',
    ]);
    $coat = Product::create([
        'category_id' => $category->id,
        'name' => 'Canvas coat',
        'price' => '79.00',
    ]);
    ProductVariant::create([
        'product_id' => $jacket->id,
        'size' => 'M',
        'color' => 'Blue',
        'stock' => 8,
    ]);
    ProductVariant::create([
        'product_id' => $coat->id,
        'size' => 'L',
        'color' => 'Khaki',
        'stock' => 2,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.variants.index'))
        ->assertOk()
        ->assertViewIs('admin.variants.index')
        ->assertSee('Denim jacket')
        ->assertSee('Canvas coat')
        ->assertSee('Blue')
        ->assertSee('Khaki')
        ->assertSee('Add a variant')
        ->assertSee('Save variant')
        ->assertSee('data-variant-edit', false);

    $this->get(route('admin.variants.index', ['product_id' => $jacket->id]))
        ->assertOk()
        ->assertSee('Blue')
        ->assertDontSee('Khaki');
});

it('denies customers access to the variants dashboard', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer)
        ->get(route('admin.variants.index'))
        ->assertForbidden();
});
