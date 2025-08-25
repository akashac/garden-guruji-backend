<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $table = 'hd4px_orders';
    protected $fillable = [
        'user_id', 'address_id', 'order_number', 'status', 'payment_method', 'total_amount', 'shipping_address'
    ];

    protected static function booted()
    {
        static::creating(function (Order $order) {
            // set only if not provided
            if (empty($order->order_number)) {
                // Option A: ULID-based (collision-resistant)
                $order->order_number = 'GG-' . Str::ulid()->toBase32(); // e.g., GG-01J4JX8Q9Z8S3...

                // Option B (if you want date based & shorter):
                // $order->order_number = 'GG' . now()->format('ymd') . '-' . strtoupper(Str::random(6));
            }
        });
    }
}
