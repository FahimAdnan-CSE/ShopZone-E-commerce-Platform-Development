<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $clothing = Category::create([
            'name' => 'Clothing',
            'slug' => 'clothing',
        ]);

        $homeAppliance = Category::create([
            'name' => 'Home Appliances',
            'slug' => 'home-appliances',
        ]);

        $smartphones = Subcategory::create([
            'category_id' => $electronics->id,
            'name' => 'Smartphones',
            'slug' => 'smartphones',
        ]);

        $mensWear = Subcategory::create([
            'category_id' => $clothing->id,
            'name' => 'Mens Wear',
            'slug' => 'mens-wear',
        ]);

        $kitchen = Subcategory::create([
            'category_id' => $homeAppliance->id,
            'name' => 'Kitchen',
            'slug' => 'kitchen',
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'subcategory_id' => $smartphones->id,
            'name' => 'iPhone 15 Pro Max',
            'slug' => 'iphone-15-pro-max',
            'description' => 'The latest iPhone with A17 Pro chip and titanium body.',
            'image' => 'dummy/iphone.jpg',
            'old_price' => 150000.00,
            'new_price' => 140000.00,
        ]);

        Product::create([
            'category_id' => $clothing->id,
            'subcategory_id' => $mensWear->id,
            'name' => 'Casual Denim Jacket',
            'slug' => 'casual-denim-jacket',
            'description' => 'Premium blue denim jacket for casual wear.',
            'image' => 'dummy/jacket.jpg',
            'old_price' => 2500.00,
            'new_price' => 1999.00,
        ]);

        Product::create([
            'category_id' => $homeAppliance->id,
            'subcategory_id' => $kitchen->id,
            'name' => 'Microwave Oven',
            'slug' => 'microwave-oven',
            'description' => '20 Liter microwave oven with auto-cook features.',
            'image' => 'dummy/microwave.jpg',
            'old_price' => null,
            'new_price' => 7500.00,
        ]);
    }
}
