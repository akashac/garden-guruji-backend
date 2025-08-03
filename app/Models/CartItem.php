<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $table = 'hd4px_cart_items';

    protected $fillable = [
        'cart_id', 'product_id', 'quantity'
    ];
}
