<?php

namespace App\Http\Controllers;

use App\Models\WatchHistory;
use App\Models\Movie;
use Illuminate\Http\Request;

class WatchHistoryController extends Controller
{
    /**
     * Tampilkan daftar watch history milik user yang login
     */
    public function index(Request $request)
    {
        $histories = WatchHistory::with('movie')
            ->where('user_id', $request->user()->id)
            ->orderBy('watched_at', 'desc')
            ->get();

        return response()->json($histories);
    }

    /**
     * Tambah movie ke watch history
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'watched_at' => 'nullable|date',
            'watch_duration' => 'nullable|integer|min:0',
            'completed' => 'nullable|boolean',
        ]);

        $validated['user_id'] = $request->user()->id;
        
        // Set default watched_at jika tidak diisi
        if (!isset($validated['watched_at'])) {
            $validated['watched_at'] = now();
        }

        $history = WatchHistory::create($validated);

        return response()->json([
            'message' => 'Watch history added successfully',
            'data' => $history->load('movie')
        ], 201);
    }

    /**
     * Tampilkan detail watch history
     */
    public function show(Request $request, $id)
    {
        $history = WatchHistory::with('movie')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($history);
    }

    /**
     * Update watch history (misal update durasi atau status completed)
     */
    public function update(Request $request, $id)
    {
        $history = WatchHistory::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'watched_at' => 'nullable|date',
            'watch_duration' => 'nullable|integer|min:0',
            'completed' => 'nullable|boolean',
        ]);

        $history->update($validated);

        return response()->json([
            'message' => 'Watch history updated successfully',
            'data' => $history->load('movie')
        ]);
    }

    /**
     * Hapus watch history
     */
    public function destroy(Request $request, $id)
    {
        $history = WatchHistory::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $history->delete();

        return response()->json([
            'message' => 'Watch history deleted successfully'
        ]);
    }
}
