<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * AdminUserSeeder
 * Seeder to create an admin user
 * Seeder لإنشاء مستخدم مدير
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * تشغيل Seeder
     */
    public function run(): void
    {
        // Check if admin already exists
        // التحقق من وجود مدير بالفعل
        $adminExists = User::where('email', 'admin@symarket.com')->exists();

        if (!$adminExists) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@symarket.com',
                'password' => Hash::make('admin123'), // Change this password!
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);

            $this->command->info('✅ Admin user created successfully!');
            $this->command->info('Email: admin@symarket.com');
            $this->command->info('Password: admin123');
            $this->command->warn('⚠️  Please change the password after first login!');
        } else {
            $this->command->info('ℹ️  Admin user already exists.');
        }
    }
}

