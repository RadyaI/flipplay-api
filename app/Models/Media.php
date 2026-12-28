<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'title',
        'type',
        'genre',
        'release_year',
        'total_episodes',
        'duration_minutes',
        'thumbnail_path',
    ];

    protected $casts = [
        'release_year' => 'integer',
        'total_episodes' => 'integer',
        'duration_minutes' => 'integer',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('watched_episodes')
            ->withTimestamps();
    }

    public function scopeSearch($query, ?string $keyword)
    {
        return $query->when($keyword, function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%");
        });
    }
}