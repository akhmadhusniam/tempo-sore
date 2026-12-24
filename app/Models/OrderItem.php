<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['product_variant_id', 'product_name', 'sku', 'size', 'color', 'unit_price', 'quantity'];
}
