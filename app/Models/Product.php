<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'description', 'price', 'is_active', 'material', 'fit', 'care', 'size_guide', 'sale_price', 'sale_starts_on', 'sale_ends_on'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /** Diskon berlaku dari hari mulai sampai akhir hari selesai. Tanggal kosong berarti tanpa batas. */
    public function onSale(): bool
    {
        $today = today()->toDateString();

        return $this->sale_price !== null && $this->sale_price < $this->price
            && ($this->sale_starts_on ?? $today) <= $today && ($this->sale_ends_on ?? $today) >= $today;
    }

    /** Harga yang dibayar pembeli saat ini. */
    public function finalPrice(): int
    {
        return $this->onSale() ? $this->sale_price : $this->price;
    }

    /** Aturannya harus sama dengan onSale(). */
    public function scopeOrderByFinalPrice(Builder $query, string $direction): void
    {
        $today = today()->toDateString();

        $query->orderByRaw(
            'case when sale_price < price and coalesce(sale_starts_on, ?) <= ? and coalesce(sale_ends_on, ?) >= ? then sale_price else price end '.($direction === 'desc' ? 'desc' : 'asc'),
            [$today, $today, $today, $today],
        );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }
}
