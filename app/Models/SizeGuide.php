<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Angka panduan ukuran yang diubah admin; bentuk tabelnya tetap dari config/shop.php. */
class SizeGuide extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'measurements'];

    protected function casts(): array
    {
        return ['measurements' => 'array'];
    }

    /** @return array<string, array> ukuran => angka per kolom */
    public static function rows(string $key): array
    {
        return self::find($key)?->measurements ?? config("shop.size_guides.$key.rows");
    }
}
