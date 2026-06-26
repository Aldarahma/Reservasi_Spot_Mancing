<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Filament\Tables\Actions\EditAction exists: " . (class_exists('Filament\Tables\Actions\EditAction') ? 'yes' : 'no') . "\n";
echo "Filament\Tables\Actions\Action exists: " . (class_exists('Filament\Tables\Actions\Action') ? 'yes' : 'no') . "\n";
echo "Filament\Actions\EditAction exists: " . (class_exists('Filament\Actions\EditAction') ? 'yes' : 'no') . "\n";
echo "Filament\Tables\Actions\DeleteBulkAction exists: " . (class_exists('Filament\Tables\Actions\DeleteBulkAction') ? 'yes' : 'no') . "\n";
echo "Filament\Actions\DeleteBulkAction exists: " . (class_exists('Filament\Actions\DeleteBulkAction') ? 'yes' : 'no') . "\n";
