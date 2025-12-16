<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
|
| Semua route di sini digunakan untuk menampilkan halaman Blade
| (frontend pages).
|
| API routes didefinisikan di routes/api.php.
|
*/


/*
|--------------------------------------------------------------------------
| LARAVEL LANDING PAGE
|--------------------------------------------------------------------------
*/
Route::view('/', 'welcome')->name('home');

/*
|--------------------------------------------------------------------------
| AUTH PAGES
|--------------------------------------------------------------------------
*/
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

/*
|--------------------------------------------------------------------------
| MOVIES PAGES
|--------------------------------------------------------------------------
*/

// Daftar semua movie
Route::view('/movies', 'movies.index')->name('movies.index');

// Detail movie {id}
Route::view('/movies/detail/{id}', 'movies.detail')->name('movies.detail');

// Tambah movie
Route::view('/movies/create', 'movies.create')->name('movies.create');

// Edit movie
Route::view('/movies/edit/{id}', 'movies.edit')->name('movies.edit');

/*
|--------------------------------------------------------------------------
| GENRES PAGE (Admin Only)
|--------------------------------------------------------------------------
*/
Route::view('/genres', 'genres.index')->name('genres.index');
