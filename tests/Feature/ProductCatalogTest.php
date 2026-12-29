<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('returns a single active product and a not found response for missing products', function () {
    $category = Category::create(['name' => 'Tops']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Cotton Shirt',
        'price' => '19.99',
    ]);

    $this->getJson("/api/products/{$product->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $product->id)
        ->assertJsonPath('data.image_url', null);

    $this->getJson('/api/products/999999')
        ->assertNotFound();
});

it('returns active products in bounded pages', function () {
    $category = Category::create(['name' => 'Tops']);

    foreach (range(1, 3) as $number) {
        Product::create([
            'category_id' => $category->id,
            'name' => "Shirt {$number}",
            'price' => '19.99',
            'is_active' => true,
            'image' => "products/shirt-{$number}.jpg",
        ]);
    }

    Product::create([
        'category_id' => $category->id,
        'name' => 'Hidden Shirt',
        'price' => '19.99',
        'is_active' => false,
    ]);

    $this->getJson('/api/products?per_page=2')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('pagination.total', 3)
        ->assertJsonMissing(['name' => 'Hidden Shirt']);

    $this->getJson('/api/categories?per_page=1')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonCount(3, 'data.0.products')
        ->assertJsonFragment(['image_url' => 'http://localhost:8000/storage/products/shirt-1.jpg'])
        ->assertJsonMissing(['name' => 'Hidden Shirt']);

    $this->getJson('/api/categories/'.$category->id.'/products?per_page=2')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('pagination.total', 3);
});

it('accepts partial product updates through patch', function () {
    $category = Category::create(['name' => 'Tops']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Cotton Shirt',
        'price' => '19.99',
    ]);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin, 'sanctum')
        ->patchJson("/api/products/{$product->id}", ['name' => 'Linen Shirt'])
        ->assertOk()
        ->assertJsonPath('data.name', 'Linen Shirt');

    expect($product->fresh()->price)->toBe('19.99');
});

it('replaces and deletes product images without leaving old files', function () {
    Storage::fake('public');

    $category = Category::create(['name' => 'Tops']);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Cotton Shirt',
        'price' => '19.99',
        'image' => 'products/old.jpg',
    ]);
    Storage::disk('public')->put('products/old.jpg', 'old image');
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin, 'sanctum')
        ->patch("/api/products/{$product->id}", [
            'image' => UploadedFile::fake()->image('new.jpg'),
        ])
        ->assertOk();

    $newImage = $product->fresh()->image;
    Storage::disk('public')->assertMissing('products/old.jpg');
    Storage::disk('public')->assertExists($newImage);

    $this->deleteJson("/api/products/{$product->id}")
        ->assertOk();

    Storage::disk('public')->assertMissing($newImage);
});
