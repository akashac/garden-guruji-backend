<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquirie extends Model
{
    use HasFactory;

    protected $table = 'hd4px_enquiries';
    protected $fillable = [
        'name', 'email', 'subject', 'message'
    ];
}
