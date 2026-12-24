<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = ['path', 'alt_text', 'sort_order'];

    public function url(): string
    {
        return asset('storage/'.$this->path);
    }
}
