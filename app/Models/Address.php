<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $table = 'hd4px_addresses';

    protected $fillable = [
        'user_id', 'name', 'phone', 'email', 'address_line1', 'address_line2', 'city', 'state', 'postal_code', 'country', 'is_default'
    ];
    protected $casts = [
        'is_default' => 'boolean',
    ];
}
