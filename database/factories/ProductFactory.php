<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;


class ProductFactory extends Factory
{
    public function definition(): array
    {
        $categories = ['sneakers', 'fashion', 'electronics', 'phones', 'watches', 'laptops', 'bags', 'accessories'];
        $category = $this->faker->randomElement($categories);
        
        $namePrefixes = [
            'sneakers' => ['Nike', 'Adidas', 'Puma', 'Reebok', 'New Balance', 'Asics', 'Under Armour', 'Vans', 'Converse', 'Jordan', 'Running Shoe', 'Sneaker', 'Basketball Shoe', 'Training Shoe', 'Walking Shoe'],
            'fashion' => ['Premium', 'Oversized', 'Slim Fit', 'Cotton', 'Designer', 'Vintage', 'Modern', 'Urban', 'Classic', 'Essential'],
            'electronics' => ['Sony', 'Samsung', 'LG', 'Panasonic', 'Philips', 'Bose', 'JBL', 'Smart', 'Wireless', 'Bluetooth'],
            'phones' => ['iPhone', 'Galaxy', 'Pixel', 'OnePlus', 'Xiaomi', 'Oppo', 'Vivo', 'Pro Max', 'Ultra', 'Plus'],
            'watches' => ['Rolex', 'Casio', 'Seiko', 'Citizen', 'Fossil', 'Apple', 'Garmin', 'Smart Watch', 'Chronograph', 'Luxury'],
            'laptops' => ['MacBook', 'ThinkPad', 'XPS', 'ZenBook', 'Spectre', 'ROG', 'Alienware', 'Pro', 'Air', 'Gaming Laptop'],
            'bags' => ['Leather', 'Canvas', 'Travel', 'Laptop', 'Gym', 'Hiking', 'School', 'Messenger', 'Backpack', 'Duffel'],
            'accessories' => ['Ray-Ban', 'Oakley', 'Gucci', 'Prada', 'Wallet', 'Belt', 'Sunglasses', 'Cap', 'Beanie', 'Scarf']
        ];

        $name = $this->faker->randomElement($namePrefixes[$category]) . ' ' . $this->faker->words(rand(1, 3), true);
        
        
        $descKeywords = '';
        if ($category === 'sneakers') {
            $descKeywords = 'shoe shoes footwear sneakers trainers ';
        } elseif ($category === 'fashion') {
            $descKeywords = 'clothing apparel shirt pants jacket ';
        }

        return [
            'name' => ucwords($name),
            'description' => $descKeywords . $this->faker->sentence(rand(6, 12)),
            'price' => $this->faker->randomFloat(2, 500, 50000),
            'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=800',
            'category' => $category,
            'stock' => $this->faker->numberBetween(0, 100),
            'is_active' => true,
        ];
    }
}
