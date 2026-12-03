<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Field yang boleh diisi (ditambah username & role)
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'avatar',
    ];

    /**
     * Field yang disembunyikan
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(MenuReview::class);
    }

    public function favoriteMenus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'menu_favorites');
    }

    public function temporaryAdminAccess(): HasOne
    {
        return $this->hasOne(TemporaryAdminAccess::class);
    }

    public function hasActiveTemporaryAdminAccess(): bool
    {
        return $this->temporaryAdminAccess()
            ->where('expires_at', '>', now())
            ->exists();
    }
}
