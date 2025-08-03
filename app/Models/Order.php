<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'hd4px_orders';
    protected $fillable = [
        'user_id', 'order_number', 'status', 'payment_method', 'total_amount', 'shipping_address'
    ];
}
