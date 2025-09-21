<?php
namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        $products = [
            // Electronics
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest Apple iPhone with advanced camera system and A17 Pro chip.',
                'price' => 999.00,
                'stock' => 50,
                'category' => 'Electronics'
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'description' => 'Premium Android smartphone with exceptional display and battery life.',
                'price' => 799.00,
                'stock' => 75,
                'category' => 'Electronics'
            ],
            [
                'name' => 'MacBook Air M3',
                'description' => 'Lightweight laptop with powerful M3 chip and all-day battery life.',
                'price' => 1299.00,
                'stock' => 30,
                'category' => 'Electronics'
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Premium noise-cancelling wireless headphones.',
                'price' => 399.00,
                'stock' => 100,
                'category' => 'Electronics'
            ],

            // Clothing
            [
                'name' => 'Classic Denim Jacket',
                'description' => 'Timeless denim jacket perfect for casual wear.',
                'price' => 89.00,
                'stock' => 200,
                'category' => 'Clothing'
            ],
            [
                'name' => 'Premium Cotton T-Shirt',
                'description' => 'Soft, comfortable cotton t-shirt available in multiple colors.',
                'price' => 25.00,
                'stock' => 500,
                'category' => 'Clothing'
            ],
            [
                'name' => 'Leather Boots',
                'description' => 'Handcrafted leather boots for durability and style.',
                'price' => 179.00,
                'stock' => 85,
                'category' => 'Clothing'
            ],

            // Books
            [
                'name' => 'The Art of Programming',
                'description' => 'Comprehensive guide to modern programming practices.',
                'price' => 49.00,
                'stock' => 150,
                'category' => 'Books'
            ],
            [
                'name' => 'Mystery Novel Collection',
                'description' => 'Box set of bestselling mystery novels.',
                'price' => 79.00,
                'stock' => 80,
                'category' => 'Books'
            ],

            // Home & Garden
            [
                'name' => 'Smart Home Hub',
                'description' => 'Central control system for all your smart home devices.',
                'price' => 199.00,
                'stock' => 60,
                'category' => 'Home & Garden'
            ],
            [
                'name' => 'Garden Tool Set',
                'description' => 'Complete set of essential gardening tools.',
                'price' => 89.00,
                'stock' => 120,
                'category' => 'Home & Garden'
            ],

            // Sports & Outdoors
            [
                'name' => 'Yoga Mat Premium',
                'description' => 'Non-slip yoga mat with excellent cushioning.',
                'price' => 59.00,
                'stock' => 200,
                'category' => 'Sports & Outdoors'
            ],
            [
                'name' => 'Hiking Backpack',
                'description' => 'Durable backpack designed for long hiking trips.',
                'price' => 149.00,
                'stock' => 90,
                'category' => 'Sports & Outdoors'
            ],

            // Health & Beauty
            [
                'name' => 'Skincare Routine Kit',
                'description' => 'Complete skincare kit for daily use.',
                'price' => 129.00,
                'stock' => 110,
                'category' => 'Health & Beauty'
            ],
            [
                'name' => 'Electric Toothbrush',
                'description' => 'Advanced electric toothbrush with multiple modes.',
                'price' => 89.00,
                'stock' => 75,
                'category' => 'Health & Beauty'
            ],

            // Toys & Games
            [
                'name' => 'Board Game Classic',
                'description' => 'Popular family board game for ages 8+.',
                'price' => 39.00,
                'stock' => 180,
                'category' => 'Toys & Games'
            ],
            [
                'name' => 'Remote Control Drone',
                'description' => 'Easy-to-fly drone with HD camera.',
                'price' => 299.00,
                'stock' => 45,
                'category' => 'Toys & Games'
            ],

            // Some low stock items for testing
            [
                'name' => 'Limited Edition Watch',
                'description' => 'Exclusive timepiece with premium materials.',
                'price' => 899.00,
                'stock' => 5, // Low stock
                'category' => 'Electronics'
            ],
            [
                'name' => 'Rare Collectible',
                'description' => 'Limited edition collectible item.',
                'price' => 199.00,
                'stock' => 3, // Low stock
                'category' => 'Toys & Games'
            ],

            // Out of stock item
            [
                'name' => 'Sold Out Item',
                'description' => 'This item is currently out of stock.',
                'price' => 99.00,
                'stock' => 0, // Out of stock
                'category' => 'Electronics'
            ]
        ];

        foreach ($products as $productData) {
            $category = $categories->firstWhere('name', $productData['category']);
            
            Product::create([
                'name' => $productData['name'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'stock' => $productData['stock'],
                'category_id' => $category->id,
            ]);
        }
    }
}