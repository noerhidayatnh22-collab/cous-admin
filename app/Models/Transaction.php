<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['product_id', 'quantity', 'total_price', 'total_profit'];

    // TAMBAHKAN KODE INI:
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}