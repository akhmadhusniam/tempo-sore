<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = ['product_id', 'sku', 'size', 'color', 'stock', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Mengubah stok dan mencatat alasannya. Panggil di dalam transaksi agar catatannya selalu cocok. */
    public function moveStock(int $change, string $reason, ?Order $order = null, ?User $user = null): void
    {
        self::whereKey($this->id)->increment('stock', $change);
        $this->stock = self::whereKey($this->id)->value('stock');
        $this->syncOriginalAttribute('stock');

        (new StockMovement(['change' => $change, 'stock_after' => $this->stock, 'reason' => $reason, 'order_id' => $order?->id, 'user_id' => $user?->id]))
            ->variant()->associate($this)->save();
    }

    /** Butuh relasi product. */
    public function label(): string
    {
        return "{$this->product->name} ({$this->color}, {$this->size})";
    }
}
