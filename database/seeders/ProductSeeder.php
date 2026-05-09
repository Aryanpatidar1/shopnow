<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // SNEAKERS (6)
            [ 'category' => 'sneakers', 'name' => 'Nike Air Max Pulse', 'price' => 8999, 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1200', 'description' => 'Ultra-comfort & street style.' ],
            [ 'category' => 'sneakers', 'name' => 'Adidas Ultraboost 24', 'price' => 10999, 'image' => 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?q=80&w=1200', 'description' => 'Premium energy-return running.' ],
            [ 'category' => 'sneakers', 'name' => 'Jordan 1 Retro High OG', 'price' => 13999, 'image' => 'https://images.unsplash.com/photo-1607522370275-f6fd21709765?q=80&w=1200', 'description' => 'Iconic silhouette, timeless style.' ],
            [ 'category' => 'sneakers', 'name' => 'Puma RS-X Reinvention', 'price' => 6499, 'image' => 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?q=80&w=1200', 'description' => 'Bold chunky retro runner.' ],
            [ 'category' => 'sneakers', 'name' => 'New Balance 990v6', 'price' => 15999, 'image' => 'https://images.unsplash.com/photo-1539185441755-769473a23570?q=80&w=1200', 'description' => 'Made in USA premium comfort.' ],
            [ 'category' => 'sneakers', 'name' => 'Converse Chuck 70 High', 'price' => 4999, 'image' => 'https://images.unsplash.com/photo-1463100099107-aa0980c362e6?q=80&w=1200', 'description' => 'Classic canvas, upgraded feel.' ],
            // FASHION (6)
            [ 'category' => 'fashion', 'name' => 'Oversized Essential Hoodie', 'price' => 2199, 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=1200', 'description' => 'Soft premium cotton blend.' ],
            [ 'category' => 'fashion', 'name' => 'Slim Fit Denim Jeans', 'price' => 3499, 'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?q=80&w=1200', 'description' => 'Flex stretch denim.' ],
            [ 'category' => 'fashion', 'name' => 'Leather Biker Jacket', 'price' => 7999, 'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?q=80&w=1200', 'description' => 'Genuine leather, premium finish.' ],
            [ 'category' => 'fashion', 'name' => 'Polo Ralph Lauren Tee', 'price' => 2999, 'image' => 'https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?q=80&w=1200', 'description' => 'Classic polo with signature crest.' ],
            [ 'category' => 'fashion', 'name' => 'Cargo Jogger Pants', 'price' => 1899, 'image' => 'https://images.unsplash.com/photo-1594938298603-c8148c4b4ac7?q=80&w=1200', 'description' => 'Multi-pocket street fashion.' ],
            [ 'category' => 'fashion', 'name' => 'Graphic Print Sweatshirt', 'price' => 1599, 'image' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?q=80&w=1200', 'description' => 'Bold street art print.' ],
            // ELECTRONICS (3)
            [ 'category' => 'electronics', 'name' => 'Sony WH-1000XM6', 'price' => 29999, 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1200', 'description' => 'Noise cancelling beast.' ],
            [ 'category' => 'electronics', 'name' => 'AirPods Pro 3', 'price' => 24999, 'image' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?q=80&w=1200', 'description' => 'Spatial audio magic.' ],
            [ 'category' => 'electronics', 'name' => 'JBL Charge 6', 'price' => 14999, 'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?q=80&w=1200', 'description' => '30hr battery, deep bass.' ],
            // PHONES (3)
            [ 'category' => 'phones', 'name' => 'iPhone 16 Pro Max', 'price' => 159999, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=1200', 'description' => 'A18 Pro chip, titanium design.' ],
            [ 'category' => 'phones', 'name' => 'Samsung Galaxy S25 Ultra', 'price' => 139999, 'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?q=80&w=1200', 'description' => 'Ultimate Android flagship.' ],
            [ 'category' => 'phones', 'name' => 'OnePlus 13 Pro', 'price' => 74999, 'image' => 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?q=80&w=1200', 'description' => 'Hasselblad camera, flagship killer.' ],
            // WATCHES (3)
            [ 'category' => 'watches', 'name' => 'Apple Watch Ultra 2', 'price' => 89900, 'image' => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?q=80&w=1200', 'description' => 'Titanium body, adventure ready.' ],
            [ 'category' => 'watches', 'name' => 'Casio G-Shock GA-2100', 'price' => 8495, 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1200', 'description' => 'Carbon Core tough digital analog.' ],
            [ 'category' => 'watches', 'name' => 'Fossil Gen 6 Smartwatch', 'price' => 22995, 'image' => 'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?q=80&w=1200', 'description' => 'Wear OS, AMOLED display.' ],
            // LAPTOPS (3)
            [ 'category' => 'laptops', 'name' => 'MacBook Pro M4 Pro', 'price' => 199900, 'image' => 'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?q=80&w=1200', 'description' => 'Blazing fast M4 Pro chip.' ],
            [ 'category' => 'laptops', 'name' => 'Dell XPS 15 OLED', 'price' => 149999, 'image' => 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?q=80&w=1200', 'description' => '4K OLED touch, ultra thin.' ],
            // BAGS (3)
            [ 'category' => 'bags', 'name' => 'Puma Pro Training Backpack', 'price' => 2999, 'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?q=80&w=1200', 'description' => '30L, waterproof ripstop.' ],
            [ 'category' => 'bags', 'name' => 'Leather Laptop Messenger Bag', 'price' => 4499, 'image' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=1200', 'description' => 'Full grain leather, fits 15".' ],
            // ACCESSORIES (3)
            [ 'category' => 'accessories', 'name' => 'Ray-Ban Aviator Classic', 'price' => 8990, 'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=1200', 'description' => 'Gold frame, G-15 lens.' ],
            [ 'category' => 'accessories', 'name' => 'Fossil Leather Bifold Wallet', 'price' => 2495, 'image' => 'https://images.unsplash.com/photo-1627123424574-724758594785?q=80&w=1200', 'description' => 'RFID blocking genuine leather.' ],
            [ 'category' => 'accessories', 'name' => 'Fitbit Charge 6 Band', 'price' => 14999, 'image' => 'https://images.unsplash.com/photo-1575311373937-040b8e1fd5b6?q=80&w=1200', 'description' => 'Heart rate, GPS, 7-day battery.' ],
        ];

        foreach ($products as $p) {
            Product::create([
                'name' => $p['name'],
                'description' => $p['description'],
                'price' => $p['price'],
                'image' => $p['image'],
                'category' => $p['category'],
                'stock' => 50,
                'is_active' => true,
            ]);
        }
    }
}
