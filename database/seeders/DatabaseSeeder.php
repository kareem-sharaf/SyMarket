<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\Crypto;
use App\Models\Currency;
use App\Models\News;
use App\Models\Stock;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        // إنشاء مستخدم مدير
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin', // ✅ Set as admin
            'email_verified_at' => now(),
        ]);

        Currency::insert([
            ['name' => 'US Dollar', 'symbol' => 'USD', 'rate' => 1.0, 'change_percent' => 0],
            ['name' => 'Euro', 'symbol' => 'EUR', 'rate' => 0.95, 'change_percent' => 0],
            ['name' => 'Syrian Pound', 'symbol' => 'SYP', 'rate' => 14500, 'change_percent' => 0],
        ]);

        Stock::insert([
            ['name' => 'Apple', 'symbol' => 'AAPL', 'price' => 180.25, 'change_percent' => 0],
            ['name' => 'Tesla', 'symbol' => 'TSLA', 'price' => 230.10, 'change_percent' => 0],
        ]);

        Crypto::insert([
            ['name' => 'Bitcoin', 'symbol' => 'BTC', 'price' => 65000, 'change_percent' => 0],
            ['name' => 'Ethereum', 'symbol' => 'ETH', 'price' => 3200, 'change_percent' => 0],
            ['name' => 'Tether', 'symbol' => 'USDT', 'price' => 1.0, 'change_percent' => 0],
        ]);

        News::insert([
            [
                'title' => 'Welcome to SyMarket',
                'content' => 'Your real-time financial dashboard is ready.',
                'source' => 'System',
                'published_at' => now(),
            ],
        ]);

        Alert::create([
            'user_id' => $user->id,
            'type' => 'crypto',
            'symbol' => 'BTC',
            'target_value' => 70000,
        ]);
    }
}
