<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = ['path', 'alt_text', 'color', 'sort_order'];

    /** Gambar baju tanpa latar, bukan foto. */
    public function isCutout(): bool
    {
        return str_ends_with($this->path, '.svg');
    }

    public function url(): string
    {
        return asset('storage/'.$this->path);
    }
}
