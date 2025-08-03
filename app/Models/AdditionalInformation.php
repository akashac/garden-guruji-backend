<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdditionalInformation  extends Model
{
    use HasFactory;

    protected $table = 'hd4px_additional_information';

    protected $fillable = [
        'product_id', 'where_to_use', 'application_frequency', 'dosage', 'instructions'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
