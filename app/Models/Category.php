<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'starts_at', 'tagline', 'photo'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    /** Urut jam; kategori tanpa jam di akhir. */
    public function scopeScheduled(Builder $query): void
    {
        $query->orderByRaw('starts_at is null, starts_at, id');
    }

    /** Sesi yang sedang berjalan menurut jam sekarang, sampai toko "tutup" pukul 21.00. */
    public static function current(Collection $scheduled): ?self
    {
        $now = now()->format('H.i');

        return $now < '21.00' ? $scheduled->whereNotNull('starts_at')->last(fn (self $category) => $category->starts_at <= $now) : null;
    }
}
