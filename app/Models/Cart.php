<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'subtotal',
        'tax',
        'total',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Get the user for this cart
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get cart items
     */
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Add or update item in cart
     */
    public function addItem($productId, $quantity = 1)
    {
        $product = Product::findOrFail($productId);

        if (!$product->isInStock()) {
            throw new \Exception('Product is out of stock');
        }

        $cartItem = $this->items()->where('product_id', $productId)->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
            $cartItem->update(['total' => $cartItem->quantity * $cartItem->price]);
        } else {
            $this->items()->create([
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $product->display_price,
                'total' => $quantity * $product->display_price,
            ]);
        }

        $this->calculateTotals();
    }

    /**
     * Remove item from cart
     */
    public function removeItem($productId)
    {
        $this->items()->where('product_id', $productId)->delete();
        $this->calculateTotals();
    }

    /**
     * Update item quantity
     */
    public function updateQuantity($productId, $quantity)
    {
        if ($quantity <= 0) {
            $this->removeItem($productId);
            return;
        }

        $cartItem = $this->items()->where('product_id', $productId)->firstOrFail();
        $cartItem->update([
            'quantity' => $quantity,
            'total' => $quantity * $cartItem->price,
        ]);

        $this->calculateTotals();
    }

    /**
     * Calculate cart totals
     */
    public function calculateTotals()
    {
        $subtotal = $this->items()->sum('total');
        $tax = $subtotal * 0.18; // 18% tax
        $total = $subtotal + $tax;

        $this->update([
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
        ]);
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        $this->items()->delete();
        $this->update(['subtotal' => 0, 'tax' => 0, 'total' => 0]);
    }

    /**
     * Check if cart is empty
     */
    public function isEmpty()
    {
        return $this->items()->count() === 0;
    }
}
