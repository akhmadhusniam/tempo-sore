<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    /** Status Midtrans yang berarti uang sudah diterima. */
    public const RECEIVED = ['settlement', 'capture'];

    protected $fillable = ['redirect_url', 'transaction_id', 'payment_type', 'status', 'gross_amount'];
}
