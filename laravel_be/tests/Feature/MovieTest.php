<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

class MovieTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_membuat_movie()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);

        $payload = [
            'title' => 'CI Movie',
            'description' => 'desc',
            'release_year' => 2020,
            'poster_path' => 'https://example.com/poster.jpg',
            'director' => 'Director',
            'duration' => 120,
            'genre_ids' => []
        ];

        $response = $this->postJson('/api/movies', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'CI Movie');
    }
}
