<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private function authorizeOwnerOrCreator(User $user)
    {
        $authUser = auth('api')->user();

        if (!$authUser) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if ($authUser->role !== 'creator' && (int) $authUser->id !== (int) $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return null;
    }

    public function index()
    {
        return UserResource::collection(User::paginate(10));
    }

    public function show(User $user)
    {
        return new UserResource($user->load('media'));
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());

        return (new UserResource($user))
            ->response()
            ->setStatusCode(201);
    }

    public function update(StoreUserRequest $request, User $user)
    {
        $user->update($request->validated());

        return new UserResource($user);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json(['message' => 'User berhasil dihapus']);
    }

    public function collection(User $user)
    {
        if ($denied = $this->authorizeOwnerOrCreator($user)) {
            return $denied;
        }

        return MediaResource::collection($user->media);
    }

    public function addToCollection(Request $request, User $user)
    {
        if ($denied = $this->authorizeOwnerOrCreator($user)) {
            return $denied;
        }

        $request->validate([
            'media_id' => 'required|integer|exists:media,id',
        ], [
            'media_id.required' => 'ID media wajib diisi',
            'media_id.exists' => 'Media tidak ditemukan',
        ]);

        if ($user->media()->where('media_id', $request->media_id)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        $user->media()->attach($request->media_id);

        return response()->json(['message' => 'Media berhasil ditambahkan ke koleksi'], 201);
    }

    public function removeFromCollection(User $user, Media $media)
    {
        if ($denied = $this->authorizeOwnerOrCreator($user)) {
            return $denied;
        }

        if (!$user->media()->where('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }

    public function updateProgress(Request $request, User $user, Media $media)
    {
        if ($denied = $this->authorizeOwnerOrCreator($user)) {
            return $denied;
        }

        $request->validate([
            'watched_episodes' => 'required|integer|min:0',
        ], [
            'watched_episodes.required' => 'Jumlah episode yang ditonton wajib diisi',
        ]);

        if (!$user->media()->where('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi'], 404);
        }

        if ($media->type !== 'series') {
            return response()->json(['message' => 'Progress hanya untuk series'], 422);
        }

        if ($request->watched_episodes > $media->total_episodes) {
            return response()->json([
                'message' => "Episode melebihi total ({$media->total_episodes})",
            ], 422);
        }

        $user->media()->updateExistingPivot($media->id, [
            'watched_episodes' => $request->watched_episodes,
        ]);

        return response()->json(['message' => 'Progress nonton diperbarui']);
    }
}