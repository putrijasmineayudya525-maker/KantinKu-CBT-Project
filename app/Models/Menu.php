<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_menu',
        'kategori',
        'kategori_id',
        'harga',
        'stok',
        'jumlah_terjual',
        'status',
        'foto',
        'deskripsi',
        'is_new',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(MenuReview::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'menu_favorites');
    }

    protected function casts(): array
    {
        return [
            'is_new' => 'boolean',
        ];
    }
}
