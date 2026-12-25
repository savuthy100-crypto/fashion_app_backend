<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('does not expose another customers address', function () {
    $owner = User::factory()->create(['role' => 'customer']);
    $otherCustomer = User::factory()->create(['role' => 'customer']);
    $address = $otherCustomer->addresses()->create([
        'recipient_name' => 'Other Customer',
        'phone' => '555-0100',
        'address_line' => '1 Example Street',
        'city' => 'Example City',
        'is_default' => true,
    ]);

    $this->actingAs($owner, 'sanctum')
        ->getJson("/api/addresses/{$address->id}")
        ->assertNotFound();
});

it('returns an empty address list and maintains one default through the API', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer, 'sanctum')
        ->getJson('/api/addresses')
        ->assertOk()
        ->assertJsonPath('data', []);

    $firstAddress = $customer->addresses()->create([
        'recipient_name' => 'Customer',
        'phone' => '555-0101',
        'address_line' => '1 Main Street',
        'city' => 'Example City',
        'is_default' => true,
    ]);
    $secondAddress = $customer->addresses()->create([
        'recipient_name' => 'Customer',
        'phone' => '555-0102',
        'address_line' => '2 Main Street',
        'city' => 'Example City',
        'is_default' => false,
    ]);

    $this->patchJson("/api/addresses/{$secondAddress->id}/default")
        ->assertOk();

    $this->assertDatabaseHas('tb_addresses', [
        'id' => $firstAddress->id,
        'is_default' => false,
    ]);
    $this->assertDatabaseHas('tb_addresses', [
        'id' => $secondAddress->id,
        'is_default' => true,
    ]);
});
