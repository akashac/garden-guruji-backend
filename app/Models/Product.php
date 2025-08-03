<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'hd4px_products';

    protected $fillable = [
        'name', 'slug', 'price', 'stock', 'short_description', 'description', 'category_id', 'image', 'is_featured'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /* relationships */
    public function faqs()    { return $this->hasMany(Faq::class); }
    public function reviews() { return $this->hasMany(Review::class); }

    public function additionalInformation()
    {
        return $this->hasOne(AdditionalInformation::class);
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->image);
    }

    /*

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    */
}
