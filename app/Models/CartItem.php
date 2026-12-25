<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = ['product_variant_id', 'quantity'];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /** Alasan barang ini tidak bisa dibeli, atau null jika bisa. */
    public function problem(): ?string
    {
        $variant = $this->variant;

        return match (true) {
            ! $variant->is_active || ! $variant->product->is_active => 'tidak dijual lagi',
            $variant->stock === 0 => 'stoknya habis',
            $variant->stock < $this->quantity => "stoknya tersisa {$variant->stock}",
            default => null,
        };
    }

    public function total(): int
    {
        return $this->variant->product->finalPrice() * $this->quantity;
    }
}
