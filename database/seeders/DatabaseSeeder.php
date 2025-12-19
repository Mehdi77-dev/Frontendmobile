<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin Users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Ismail Admin',
            'email' => 'ismail@ridayin.com',
            'password' => Hash::make('123456789'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Mehdi Admin',
            'email' => 'mehdi@ridayin.com',
            'password' => Hash::make('123456789'),
            'role' => 'admin',
        ]);

        // Client User
        User::factory()->create([
            'name' => 'Client User',
            'email' => 'client@example.com',
            'password' => Hash::make('password'),
            'role' => 'client',
        ]);

        // Categories
        $costume = Category::create(['name' => 'Costume', 'icon_url' => 'http://10.0.2.2:8000/icons/costume.png']);
        $caftan = Category::create(['name' => 'Caftan', 'icon_url' => 'http://10.0.2.2:8000/icons/caftan.png']);
        $vocation = Category::create(['name' => 'Vocation', 'icon_url' => 'http://10.0.2.2:8000/icons/vocation.png']);

        // Products
        Product::create([
            'name' => 'Caftan Royal Bleu',
            'description' => 'Un magnifique caftan bleu roi avec broderie dorée, idéal pour les mariages.',
            'category_id' => $caftan->id,
            'size' => 'M',
            'price_per_day' => 1500.00,
            'availability' => true,
        ]);

        Product::create([
            'name' => 'Costume Italien Noir',
            'description' => 'Costume complet noir, coupe italienne cintrée. Inclus veste et pantalon.',
            'category_id' => $costume->id,
            'size' => 'L',
            'price_per_day' => 800.00,
            'availability' => true,
        ]);

        Product::create([
            'name' => 'Robe de Soirée Rouge',
            'description' => 'Robe longue rouge parfaite pour les soirées de gala.',
            'category_id' => $vocation->id,
            'size' => 'S',
            'price_per_day' => 1200.00,
            'availability' => true,
        ]);
    }
}
