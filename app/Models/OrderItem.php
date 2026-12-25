<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = ['product_variant_id', 'product_name', 'sku', 'size', 'color', 'unit_price', 'normal_price', 'quantity'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Potongan dari harga normal; 0 untuk pesanan lama yang harga normalnya tidak tercatat. */
    public function discount(): int
    {
        return (($this->normal_price ?? $this->unit_price) - $this->unit_price) * $this->quantity;
    }
}
