<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Movie;
use App\Models\WatchHistory;
use Laravel\Sanctum\Sanctum;

class WatchHistoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user dapat melihat daftar watch history
     */
    public function test_user_dapat_melihat_daftar_watch_history()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();
        
        WatchHistory::create([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'watched_at' => now(),
            'completed' => true,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/watch-histories');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    /**
     * Test user dapat menambah watch history
     */
    public function test_user_dapat_menambah_watch_history()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        Sanctum::actingAs($user);

        $payload = [
            'movie_id' => $movie->id,
            'watch_duration' => 90,
            'completed' => false,
        ];

        $response = $this->postJson('/api/watch-histories', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('message', 'Watch history added successfully');

        $this->assertDatabaseHas('watch_histories', [
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'completed' => false,
        ]);
    }

    /**
     * Test user dapat menonton film yang sama berkali-kali (berbeda dari favorites)
     */
    public function test_user_dapat_menonton_film_sama_berkali_kali()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        // Watch pertama
        WatchHistory::create([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'watched_at' => now()->subDays(7),
            'completed' => true,
        ]);

        Sanctum::actingAs($user);

        // Watch kedua
        $response = $this->postJson('/api/watch-histories', [
            'movie_id' => $movie->id,
            'completed' => true,
        ]);

        $response->assertStatus(201);

        // Harus ada 2 record
        $this->assertDatabaseCount('watch_histories', 2);
    }

    /**
     * Test user dapat update watch history
     */
    public function test_user_dapat_update_watch_history()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        $history = WatchHistory::create([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'watched_at' => now(),
            'completed' => false,
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson("/api/watch-histories/{$history->id}", [
            'watch_duration' => 120,
            'completed' => true,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Watch history updated successfully');

        $this->assertDatabaseHas('watch_histories', [
            'id' => $history->id,
            'completed' => true,
            'watch_duration' => 120,
        ]);
    }

    /**
     * Test user dapat menghapus watch history
     */
    public function test_user_dapat_menghapus_watch_history()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        $history = WatchHistory::create([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'watched_at' => now(),
        ]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/watch-histories/{$history->id}");

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Watch history deleted successfully');

        $this->assertDatabaseMissing('watch_histories', [
            'id' => $history->id,
        ]);
    }

    /**
     * Test user tidak dapat akses watch history user lain
     */
    public function test_user_tidak_dapat_akses_watch_history_user_lain()
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        $history = WatchHistory::create([
            'user_id' => $user1->id,
            'movie_id' => $movie->id,
            'watched_at' => now(),
        ]);

        // Login sebagai user2, coba akses history milik user1
        Sanctum::actingAs($user2);

        $response = $this->getJson("/api/watch-histories/{$history->id}");

        $response->assertStatus(404);
    }
}
