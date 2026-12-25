<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('rate limits repeated authentication attempts', function () {
    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/login', [
            'email' => 'unknown@example.com',
            'password' => 'incorrect-password',
        ])->assertUnprocessable();
    }

    $this->postJson('/api/login', [
        'email' => 'unknown@example.com',
        'password' => 'incorrect-password',
    ])->assertTooManyRequests();
});

it('rejects a Sanctum token after the configured expiration period', function () {
    config(['sanctum.expiration' => 1]);
    $user = User::factory()->create();
    $token = $user->createToken('expiration-test')->plainTextToken;

    $this->travel(2)->minutes();

    $this->withToken($token)
        ->getJson('/api/me')
        ->assertUnauthorized();
});
