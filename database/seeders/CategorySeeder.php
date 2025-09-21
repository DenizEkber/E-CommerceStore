<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and gadgets including smartphones, laptops, and accessories.'
            ],
            [
                'name' => 'Clothing',
                'description' => 'Fashion and apparel for men, women, and children.'
            ],
            [
                'name' => 'Books',
                'description' => 'Books across various genres including fiction, non-fiction, and educational materials.'
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement, furniture, and gardening supplies.'
            ],
            [
                'name' => 'Sports & Outdoors',
                'description' => 'Sports equipment, outdoor gear, and fitness accessories.'
            ],
            [
                'name' => 'Health & Beauty',
                'description' => 'Personal care products, cosmetics, and health supplements.'
            ],
            [
                'name' => 'Toys & Games',
                'description' => 'Toys, games, and entertainment products for all ages.'
            ],
            [
                'name' => 'Automotive',
                'description' => 'Car accessories, tools, and automotive supplies.'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
