<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_bisa_register_dan_login()
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'password' => 'password123'
        ];

        $this->postJson('/api/register', $payload)
            ->assertStatus(201);

        $this->postJson('/api/login', [
            'email' => $payload['email'],
            'password' => $payload['password']
        ])
            ->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['token']
            ]);
    }
}
