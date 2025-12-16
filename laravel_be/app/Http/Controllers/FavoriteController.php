<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Movie;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Tampilkan daftar favorites milik user yang login
     */
    public function index(Request $request)
    {
        $favorites = Favorite::with('movie')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($favorites);
    }

    /**
     * Tambah movie ke favorites
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = $request->user()->id;

        // Cegah user menambahkan movie yang sama dua kali
        $exists = Favorite::where('user_id', $validated['user_id'])
            ->where('movie_id', $validated['movie_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Movie is already in your favorites'
            ], 400);
        }

        $favorite = Favorite::create($validated);

        return response()->json([
            'message' => 'Movie added to favorites successfully',
            'data' => $favorite->load('movie')
        ], 201);
    }

    /**
     * Tampilkan detail favorite
     */
    public function show(Request $request, $id)
    {
        $favorite = Favorite::with('movie')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($favorite);
    }

    /**
     * Update notes pada favorite
     */
    public function update(Request $request, $id)
    {
        $favorite = Favorite::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $favorite->update($validated);

        return response()->json([
            'message' => 'Favorite updated successfully',
            'data' => $favorite->load('movie')
        ]);
    }

    /**
     * Hapus movie dari favorites
     */
    public function destroy(Request $request, $id)
    {
        $favorite = Favorite::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $favorite->delete();

        return response()->json([
            'message' => 'Movie removed from favorites successfully'
        ]);
    }
}
