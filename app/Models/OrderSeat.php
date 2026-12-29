<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
| Simpan di: app/Models/OrderSeat.php
*/

class OrderSeat extends Model
{
    protected $fillable = [
        'order_id',
        'concert_slug',
        'seat',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}