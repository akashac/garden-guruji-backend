<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $table = 'hd4px_enquiries';
    protected $fillable = [
        'name','email','phone','order_id','subject','message','status'
    ];
}
