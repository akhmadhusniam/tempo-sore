<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = ['path', 'alt_text', 'color', 'sort_order'];

    /** Foto baju tanpa latar dari seeder. Unggahan admin bernama acak, jadi tidak pernah cocok. */
    public function isCutout(): bool
    {
        return str_ends_with($this->path, '-potong.webp');
    }

    public function url(): string
    {
        return asset('storage/'.$this->path);
    }
}
