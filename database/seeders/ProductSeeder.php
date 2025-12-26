<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Enums\MediaCollection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->delete();

        $products = [
            [
                'name' => 'Wireless Mouse',
                'price' => 7500,
                'quantity' => 15,
                'image' => public_path('images/wireless-mouse.webp'),
            ],
            [
                'name' => 'Mechanical Keyboard',
                'price' => 35000,
                'quantity' => 10,
                'image' => public_path('images/mechanical-keyboard.webp'),
            ],
            [
                'name' => 'USB-C Charger',
                'price' => 12000,
                'quantity' => 20,
                'image' => public_path('images/usb-charger.jpg'),
            ],
            [
                'name' => 'Bluetooth Headphones',
                'price' => 45000,
                'quantity' => 8,
                'image' => public_path('images/bluetooth-headphones.jpg'),
            ],
            [
                'name' => 'Laptop Stand',
                'price' => 18000,
                'quantity' => 12,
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
