<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $table = 'hd4px_coupons';

    protected $fillable = [
        'code', 'type', 'value', 'min_cart_value', 'usage_limit', 'used', 'start_date', 'end_date', 'is_active'
    ];
}
