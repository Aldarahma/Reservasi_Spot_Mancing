<?php
$firstNames = ['Agus', 'Budi', 'Cipto', 'Doni', 'Eko', 'Fajar', 'Gilang', 'Hadi', 'Iwan', 'Joko'];
$lastNames = ['Pratama', 'Saputra', 'Setiawan', 'Wijaya', 'Nugroho', 'Kurniawan', 'Santoso', 'Gunawan'];

\App\Models\Reservation::all()->each(function ($res) use ($firstNames, $lastNames) {
    $newName = trim(preg_replace('/\d+/', '', str_replace('Guest', '', $res->name)));
    if (empty($newName)) {
        $newName = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    }
    $res->update(['name' => $newName]);
});
echo "Done fixing names!\n";
