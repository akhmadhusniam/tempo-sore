<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['recipient_name', 'phone', 'street', 'district', 'city', 'province', 'postal_code', 'is_default'];

    protected function casts(): array
    {
        return ['is_default' => 'boolean'];
    }

    public function full(): string
    {
        return "{$this->street}, {$this->district}, {$this->city}, {$this->province} {$this->postal_code}";
    }
}
