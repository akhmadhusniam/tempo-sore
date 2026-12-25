<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Nilai yang diubah admin; menggantikan nilai bawaan dengan nama yang sama di config/shop.php. */
class Setting extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'integer'];
    }
}
