<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'discount_price',
        'stock',
        'image',
        'category',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    
    public function getDisplayPriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }

    
    public function isInStock()
    {
        return $this->stock > 0 && $this->is_active;
    }

    
    public function getDiscountPercentageAttribute()
    {
        if (!$this->discount_price) {
            return 0;
        }
        return round(((($this->price - $this->discount_price) / $this->price) * 100), 0);
    }

    
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
