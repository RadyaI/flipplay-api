<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // GET /api/media (bisa ?search=judul)
    public function index(Request $request)
    {
        $media = Media::with('users')
            ->search($request->query('search'))
            ->paginate(10);

        return MediaResource::collection($media);
    }

    // GET /api/media/{media}
    public function show(Media $media)
    {
        return new MediaResource($media->load('users'));
    }

    // POST /api/media
    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail_path')) {
            $data['thumbnail_path'] = $request->file('thumbnail_path')
                ->store('media/thumbnails', 'public');
        }

        $media = Media::create($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    // PATCH /api/media/{media}
    public function update(StoreMediaRequest $request, Media $media)
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail_path')) {
            if ($media->thumbnail_path) {
                Storage::disk('public')->delete($media->thumbnail_path);
            }

            $data['thumbnail_path'] = $request->file('thumbnail_path')
                ->store('media/thumbnails', 'public');
        }

        $media->update($data);

        return new MediaResource($media);
    }

    // DELETE /api/media/{media}
    public function destroy(Media $media)
    {
        if ($media->thumbnail_path) {
            Storage::disk('public')->delete($media->thumbnail_path);
        }

        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}