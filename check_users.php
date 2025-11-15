<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Users and Roles ===\n\n";

$users = \App\Models\User::select('id', 'name', 'email', 'role')->get();

if ($users->isEmpty()) {
    echo "No users found.\n";
} else {
    foreach ($users as $user) {
        echo sprintf(
            "ID: %d | Name: %s | Email: %s | Role: %s\n",
            $user->id,
            $user->name,
            $user->email,
            $user->role ?? 'NULL'
        );
    }
}

echo "\n=== Admin Users ===\n";
$admins = \App\Models\User::where('role', 'admin')->get(['id', 'name', 'email']);
if ($admins->isEmpty()) {
    echo "No admin users found. Use one of these commands:\n";
    echo "  php artisan db:seed --class=AdminUserSeeder\n";
    echo "  Or see QUICK_ADMIN_SETUP.md\n";
} else {
    foreach ($admins as $admin) {
        echo "✓ {$admin->name} ({$admin->email})\n";
    }
}

