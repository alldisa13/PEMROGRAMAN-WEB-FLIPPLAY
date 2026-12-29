<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

// 'role' SENGAJA tidak masuk $fillable: kalau masuk, siapa pun bisa
// mendaftar dengan "role": "creator" lewat mass assignment.
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_USER = 'user';
    public const ROLE_CREATOR = 'creator';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // otomatis di-hash saat disimpan
        ];
    }

    public function isCreator(): bool
    {
        return $this->role === self::ROLE_CREATOR;
    }

    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'media_user')->withTimestamps();
    }

    // ---- JWTSubject ----

    /** Nilai yang disimpan di klaim "sub" pada payload token. */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /** Klaim tambahan di payload (dikosongkan; role dibaca dari database). */
    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
