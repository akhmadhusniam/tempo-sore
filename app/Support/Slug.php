<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slug
{
    /** @param class-string<Model> $model */
    public static function unique(string $model, string $name): string
    {
        $slug = $base = Str::slug($name) ?: 'item';

        for ($i = 2; $model::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
