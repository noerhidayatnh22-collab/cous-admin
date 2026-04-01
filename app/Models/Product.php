<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Tambahkan baris di bawah ini:
    protected $fillable = [
        'brand', 
        'name', 
        'size', 
        'stock', 
        'buying_price', 
        'selling_price'
    ];
}
