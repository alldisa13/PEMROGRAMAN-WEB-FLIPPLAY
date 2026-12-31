<?php

namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\VisitHistory;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $histories = VisitHistory::with('media')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('visited_at')
            ->get();

        return response()->json(['data' => $histories->map(fn ($h) => [
            'id' => $h->id,
            'visited_at' => $h->visited_at->toIso8601String(),
            'media' => new MediaResource($h->media),
        ])]);
    }

    public function store(Request $request, Media $media)
    {
        VisitHistory::updateOrCreate(
            ['user_id' => $request->user()->id, 'media_id' => $media->id],
            ['visited_at' => now()]
        );

        return response()->json(['message' => 'Kunjungan dicatat']);
    }

    public function destroy(Request $request, Media $media)
    {
        $deleted = VisitHistory::where('user_id', $request->user()->id)
            ->where('media_id', $media->id)
            ->delete();

        if (! $deleted) {
            return response()->json(['message' => 'Riwayat tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'Riwayat dihapus']);
    }
}
