<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Creator Studio: CRUD konten (media). Seluruh route-nya hanya untuk role creator.
 */
class MediaController extends Controller
{
    public function index(Request $request)
    {
        return MediaResource::collection(Media::query()->filter($request)->paginate(10));
    }

    public function store(StoreMediaRequest $request)
    {
        $data = $request->safe()->except('thumbnail');

        if ($request->hasFile('thumbnail')) {
            // disimpan di storage/app/public/thumbnails dengan nama acak
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media = Media::create($data)->refresh();

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    public function show(Media $media)
    {
        return new MediaResource($media->load('users'));
    }

    public function update(StoreMediaRequest $request, Media $media)
    {
        $data = $request->safe()->except('thumbnail');

        if ($request->hasFile('thumbnail')) {
            if ($media->thumbnail_path) {
                Storage::disk('public')->delete($media->thumbnail_path); // hapus file lama
            }
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media->update($data);

        return new MediaResource($media->refresh());
    }

    public function destroy(Media $media)
    {
        if ($media->thumbnail_path) {
            Storage::disk('public')->delete($media->thumbnail_path);
        }
        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
