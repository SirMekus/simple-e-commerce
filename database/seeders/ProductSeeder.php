<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Enums\MediaCollection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure directory exists
        // Storage::disk('public')->makeDirectory('products');
        // dd(asset('products/banana.jpg'));
        DB::table('products')->delete();

        $products = [
            [
                'name' => 'Wireless Mouse',
                'price' => 7500,
                'quantity' => 15,
                // 'low_stock_threshold' => 5,
                'image' => public_path('images/wireless-mouse.webp'),
                // asset('products/wireless-mouse.jpg')
            ],
            [
                'name' => 'Mechanical Keyboard',
                'price' => 35000,
                'quantity' => 10,
                // 'low_stock_threshold' => 3,
                'image' => public_path('images/mechanical-keyboard.webp'),
                // asset('products/bluetooth-headphones.jpg')
            ],
            [
                'name' => 'USB-C Charger',
                'price' => 12000,
                'quantity' => 20,
                // 'low_stock_threshold' => 5,
                'image' => public_path('images/usb-charger.jpg'),
            ],
            [
                'name' => 'Bluetooth Headphones',
                'price' => 45000,
                'quantity' => 8,
                // 'low_stock_threshold' => 3,
                'image' => public_path('images/bluetooth-headphones.jpg'),
            ],
            [
                'name' => 'Laptop Stand',
                'price' => 18000,
                'quantity' => 12,
                // 'low_stock_threshold' => 4,
                'image' => public_path('images/laptop-stand.webp'),
            ],
        ];

        DB::transaction(function () use ($products) {
            foreach ($products as $product) {
                // Extract the image from the product data then delete it from the array
                $imagePath = $product['image'];
                unset($product['image']);
                $product = Product::create($product);
                $product->copyMedia($imagePath)
                    ->toMediaCollection(MediaCollection::PRODUCTS->value);
            }
        });
    }
}
