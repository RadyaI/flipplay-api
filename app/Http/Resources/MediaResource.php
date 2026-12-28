<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'release_year' => $this->release_year,
            'total_episodes' => $this->total_episodes,
            'duration_minutes' => $this->duration_minutes,
            'thumbnail_path' => $this->thumbnail_path,
            'thumbnail_url' => $this->thumbnail_path
                ? asset('storage/' . $this->thumbnail_path)
                : null,

            'watched_episodes' => $this->whenPivotLoaded(
                'media_user',
                fn () => $this->pivot->watched_episodes
            ),

            'users' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}