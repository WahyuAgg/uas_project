<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Movie;
use Illuminate\Http\Request;

class ReviewController extends Controller
{

    public function index(Request $request)
    {
        $movieId = $request->query('movie_id');

        $reviews = Review::with(['movie', 'user'])
            ->when($movieId, fn($q) => $q->where('movie_id', $movieId))
            ->latest()
            ->get();

        return response()->json($reviews);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'review_title' => 'required|string|max:255',
            'review_description' => 'nullable|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $validated['user_id'] = $request->user()->id;


        // Cegah 1 user review film yang sama dua kali
        $exists = Review::where('movie_id', $validated['movie_id'])
            ->where('user_id', $validated['user_id'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'You have already reviewed this movie'], 400);
        }

        $review = Review::create($validated);

        // Update average rating movie
        $this->updateMovieAverage($review->movie_id);

        return response()->json([
            'message' => 'Review created successfully',
            'data' => $review->load(['movie', 'user'])
        ], 201);
    }

    /**
     * Tampilkan detail review
     */
    public function show($id)
    {
        $review = Review::with(['movie', 'user'])->findOrFail($id);
        return response()->json($review);
    }

    /**
     * Update review
     */
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $validated = $request->validate([
            'review_title' => 'sometimes|required|string|max:255',
            'review_description' => 'nullable|string',
            'rating' => 'sometimes|required|integer|min:1|max:5',
        ]);

        $review->update($validated);

        // Update average rating movie
        $this->updateMovieAverage($review->movie_id);

        return response()->json([
            'message' => 'Review updated successfully',
            'data' => $review->load(['movie', 'user'])
        ]);
    }

    /**
     * Hapus review
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        // Ambil ID user dari token Sanctum
        $currentUserId = auth()->id();

        // Cek apakah user yang login adalah pembuat review atau admin
        if ($review->user_id !== $currentUserId && auth()->user()->role !== 'admin') {
            return response()->json([
                'message' => 'You are not authorized to delete this review.'
            ], 403);
        }


        $movieId = $review->movie_id;

        $review->delete();

        // Update average rating setelah review dihapus
        $this->updateMovieAverage($movieId);

        return response()->json([
            'message' => 'Review deleted successfully'
        ]);
    }


    /**
     * Helper: update nilai rata-rata rating di tabel movies
     */
    private function updateMovieAverage($movieId)
    {
        $movie = Movie::find($movieId);

        if ($movie) {
            $average = round($movie->reviews()->avg('rating') ?? 0, 2);
            $movie->update(['average_rating' => $average]);
        }
    }
}
