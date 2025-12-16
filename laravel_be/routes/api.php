<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\WatchHistoryController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Public)
|--------------------------------------------------------------------------
*/
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);



/*
|--------------------------------------------------------------------------
| USER ROUTES (auth:sanctum, role:user OR admin)
|--------------------------------------------------------------------------
|
| User bisa:
| - Melihat daftar movie & detail movie
| - Menambahkan, mengedit, dan menghapus review miliknya sendiri
| - Mengelola daftar favorites/bookmark film
| - Mengelola riwayat tontonan (watch history)
|
*/
Route::middleware(['auth:sanctum', 'token.check', 'role:admin,user'])->group(function () {

    // Cek token user (test)
    Route::get('/testing_admin_or_user', fn() => response()->json(['message' => 'success']));

    // Logout
    Route::post('/logout', [LoginController::class, 'logout']);

    // Movies (hanya GET)
    Route::apiResource('movies', MovieController::class)->only(['index', 'show']);

    // Reviews (CRUD penuh untuk user-nya)
    Route::apiResource('reviews', ReviewController::class);

    // Favorites (CRUD penuh untuk user-nya)
    Route::apiResource('favorites', FavoriteController::class);

    // Watch Histories (CRUD penuh untuk user-nya)
    Route::apiResource('watch-histories', WatchHistoryController::class);

    // Get user info (token owner)
    Route::get('/user', fn(Request $request) => $request->user());
});



/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (auth:sanctum, role:admin)
|--------------------------------------------------------------------------
|
| Admin bisa:
| - CRUD penuh movies dan genres
| - Menghapus atau mengedit review siapa pun
*/
Route::middleware(['auth:sanctum', 'token.check', 'role:admin'])->group(function () {

    // Test route for admin only
    Route::get('/testing_admin', fn() => response()->json(['message' => 'success']));

    // Movies (CRUD penuh)
    Route::apiResource('movies', MovieController::class)->except(['index', 'show']);

    // Genres (CRUD penuh)
    Route::apiResource('genres', GenreController::class);

    // Admin dapat menghapus atau mengedit review siapa pun (opsional, jika ingin override logic user)
    // Route::apiResource('reviews', ReviewController::class)->only(['update', 'destroy']);
});
