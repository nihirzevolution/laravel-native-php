<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // --------------------
        // Create Admin
        // --------------------
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // --------------------
        // Create Owner
        // --------------------
        $owner = User::create([
            'name' => 'Shop Owner',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        // --------------------
        // Create User
        // --------------------
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // --------------------
        // Create Shop for owner
        // --------------------
        $shop = Shop::create([
            'shop_name' => 'Demo Shop',
            'owner_name' => $owner->id . '-OWNER',
            'owner_id' => $owner->id,
            'location' => 'Demo Location',
        ]);

        // --------------------
        // Create Products for the shop
        // --------------------
        $products = [
            ['product_name' => 'Tea', 'price' => 10],
            ['product_name' => 'Coffee', 'price' => 25],
            ['product_name' => 'Chocolate', 'price' => 15],
        ];

        foreach ($products as $product) {
            Product::create([
                'shop_id' => $shop->id,
                'product_name' => $product['product_name'],
                'price' => $product['price'],
            ]);
        }

        $owner = User::where('role', 'owner')->first();

        if ($owner && !$owner->shop) {
            $shop = Shop::create([
                'shop_name' => 'Demo Shop',
                'owner_id' => $owner->id,
                'owner_name' => $owner->id . '-OWNER',
                'location' => 'Demo Location',
            ]);
        }
    }
}
