<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'hd4px_reviews';

    protected $fillable = [
        'user_id',
        'product_id',
        'rating',        // tinyInt 1-5
        'comment',
    ];

    /* ────────────────
     |  Relationships  |
     ─────────────────*/
    public function user() { return $this->belongsTo(User::class); }
    public function product() { return $this->belongsTo(Product::class); }


    /* ────────────────
     |  Accessors      |
     ─────────────────*/
    public function getReviewerNameAttribute(): string
    {
        return $this->user->name ?? 'Anonymous';
    }
}
