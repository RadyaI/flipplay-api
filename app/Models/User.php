<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // 'role' sengaja TIDAK dimasukkan ke $fillable,
    // biar orang nggak bisa daftar sebagai creator lewat request register
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi many-to-many: koleksi media milik user
    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class)
            ->withPivot('watched_episodes')
            ->withTimestamps();
    }

    // Wajib dari JWTSubject: identitas yang disimpan di token (claim "sub")
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Wajib dari JWTSubject: claim tambahan (kita kosongin)
    public function getJWTCustomClaims(): array
    {
        return [];
    }
}