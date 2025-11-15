<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = $argv[1] ?? 'admin@admin.com';

echo "Updating user: {$email}\n";

$user = \App\Models\User::where('email', $email)->first();

if (!$user) {
    echo "❌ User not found!\n";
    exit(1);
}

$user->role = 'admin';
$user->save();

echo "✅ User '{$user->name}' ({$user->email}) updated to admin!\n";
echo "Now you can access /admin after logging in.\n";

