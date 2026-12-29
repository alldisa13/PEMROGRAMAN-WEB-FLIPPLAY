<?php

namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

/**
 * Katalog publik (read-only). Boleh diakses siapa saja tanpa token.
 * Operasi tulis (create/update/delete) ada di Creator\MediaController.
 */
class MediaController extends Controller
{
    public function index(Request $request)
    {
        return MediaResource::collection(Media::query()->filter($request)->paginate(10));
    }

    public function show(Media $media)
    {
        // Sengaja tidak memuat daftar 'users' agar data pengguna tidak terbuka untuk publik
        return new MediaResource($media);
    }
}
