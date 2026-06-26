<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Models\User::where('email', 'admin@example.com')->first();
Illuminate\Support\Facades\Auth::login($user);

echo "Super Admin Role? " . ($user->hasRole('super_admin') ? 'Yes' : 'No') . "\n";
echo "ViewAny Reservation? " . ($user->can('viewAny', App\Models\Reservation::class) ? 'Yes' : 'No') . "\n";
echo "ViewAny Angler? " . ($user->can('viewAny', App\Models\Angler::class) ? 'Yes' : 'No') . "\n";
