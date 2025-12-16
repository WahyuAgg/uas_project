<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Movie;
use App\Models\Favorite;
use Laravel\Sanctum\Sanctum;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user dapat melihat daftar favorites
     */
    public function test_user_dapat_melihat_daftar_favorites()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();
        
        Favorite::create([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'notes' => 'Wajib tonton!',
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/favorites');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    /**
     * Test user dapat menambah favorite
     */
    public function test_user_dapat_menambah_favorite()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        Sanctum::actingAs($user);

        $payload = [
            'movie_id' => $movie->id,
            'notes' => 'Ingin ditonton minggu depan',
        ];

        $response = $this->postJson('/api/favorites', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('message', 'Movie added to favorites successfully');

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'movie_id' => $movie->id,
        ]);
    }

    /**
     * Test user tidak dapat menambah movie yang sama dua kali
     */
    public function test_user_tidak_dapat_duplicate_favorite()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        Favorite::create([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
        ]);

        Sanctum::actingAs($user);

        $payload = [
            'movie_id' => $movie->id,
        ];

        $response = $this->postJson('/api/favorites', $payload);

        $response->assertStatus(400)
            ->assertJsonPath('message', 'Movie is already in your favorites');
    }

    /**
     * Test user dapat update notes pada favorite
     */
    public function test_user_dapat_update_favorite_notes()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        $favorite = Favorite::create([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'notes' => 'Notes lama',
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson("/api/favorites/{$favorite->id}", [
            'notes' => 'Notes baru yang diupdate',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Favorite updated successfully');

        $this->assertDatabaseHas('favorites', [
            'id' => $favorite->id,
            'notes' => 'Notes baru yang diupdate',
        ]);
    }

    /**
     * Test user dapat menghapus favorite
     */
    public function test_user_dapat_menghapus_favorite()
    {
        $user = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        $favorite = Favorite::create([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
        ]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/favorites/{$favorite->id}");

        $response->assertStatus(200)
            ->assertJsonPath('message', 'Movie removed from favorites successfully');

        $this->assertDatabaseMissing('favorites', [
            'id' => $favorite->id,
        ]);
    }

    /**
     * Test user tidak dapat akses favorite user lain
     */
    public function test_user_tidak_dapat_akses_favorite_user_lain()
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        $movie = Movie::factory()->create();

        $favorite = Favorite::create([
            'user_id' => $user1->id,
            'movie_id' => $movie->id,
        ]);

        // Login sebagai user2, coba akses favorite milik user1
        Sanctum::actingAs($user2);

        $response = $this->getJson("/api/favorites/{$favorite->id}");

        $response->assertStatus(404);
    }
}
