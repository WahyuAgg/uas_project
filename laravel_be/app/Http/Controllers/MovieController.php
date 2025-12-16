<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Http\Request;

class MovieController extends Controller
{

    public function index()
    {
        $movies = Movie::with(['genres'])->latest()->get();
        return response()->json($movies);
    }

    /**
     * Simpan movie baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'poster_path' => 'nullable|string',
            'director' => 'nullable|string|max:255',
            'duration' => 'nullable|integer|min:0',
            'genre_ids' => 'nullable|array',
            'genre_ids.*' => 'exists:genres,id',
        ]);

        // Buat movie baru
        $movie = Movie::create($validated);

        // Sinkronkan genre (many-to-many)
        if ($request->has('genre_ids')) {
            $movie->genres()->sync($request->genre_ids);
        }

        return response()->json([
            'message' => 'Movie created successfully',
            'data' => $movie->load('genres')
        ], 201);
    }

    /**
     * Tampilkan detail movie
     */
    public function show($id)
    {
        $movie = Movie::with(['genres', 'reviews.user'])->findOrFail($id);
        return response()->json($movie);
    }

    /**
     * Update movie
     */
    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'release_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'poster_path' => 'nullable|string',
            'director' => 'nullable|string|max:255',
            'duration' => 'nullable|integer|min:0',
            'genre_ids' => 'nullable|array',
            'genre_ids.*' => 'exists:genres,id',
        ]);

        $movie->update($validated);

        if ($request->has('genre_ids')) {
            $movie->genres()->sync($request->genre_ids);
        }

        return response()->json([
            'message' => 'Movie updated successfully',
            'data' => $movie->load('genres')
        ]);
    }

    /**
     * Hapus movie
     */
    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->delete();

        return response()->json(['message' => 'Movie deleted successfully']);
    }

}
