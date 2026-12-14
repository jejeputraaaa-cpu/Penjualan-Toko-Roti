<?php

require __DIR__ . '/../../vendor/autoload.php';

// Paksa env ke database testing terisolasi sebelum boot Laravel
putenv('APP_ENV=testing');
putenv('DB_CONNECTION=mysql');
putenv('DB_HOST=127.0.0.1');
putenv('DB_PORT=3306');
putenv('DB_DATABASE=modern_bakery_qa_test');
putenv('DB_USERNAME=root');
putenv('DB_PASSWORD=');
$_ENV['DB_CONNECTION'] = 'mysql';
$_ENV['DB_DATABASE'] = 'modern_bakery_qa_test';
$_SERVER['DB_CONNECTION'] = 'mysql';
$_SERVER['DB_DATABASE'] = 'modern_bakery_qa_test';

$app = require __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$activeDb = Illuminate\Support\Facades\DB::connection()->getDatabaseName();
if ($activeDb !== 'modern_bakery_qa_test') {
    fwrite(STDERR, "ABORT: Connected to unexpected DB: {$activeDb}\n");
    exit(1);
}

echo "Connected safely to isolated DB: {$activeDb}\n";

// Reset & migrate fresh HANYA pada modern_bakery_qa_test
Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force' => true]);

// Buat dummy PNG untuk produk QA
$publicDir = __DIR__ . '/../../storage/app/public/products';
if (!is_dir($publicDir)) {
    mkdir($publicDir, 0775, true);
}
$seedPhotoRel = 'products/qa_seed_roti.png';
$pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAoAAAAKCAYAAACNMs+9AAAAFUlEQVR42mP8z8BQz0AEYBxVSF+FABJADveWkH6oAAAAAElFTkSuQmCC');
file_put_contents(__DIR__ . '/../../storage/app/public/' . $seedPhotoRel, $pngBytes);

// Buat user QA
foreach ([
    ['nama' => 'QA Owner', 'username' => 'qa_owner', 'role' => 'owner'],
    ['nama' => 'QA Admin', 'username' => 'qa_admin', 'role' => 'admin'],
    ['nama' => 'QA Kasir', 'username' => 'qa_kasir', 'role' => 'kasir'],
    ['nama' => 'QA Admin Kasir', 'username' => 'qa_admin_kasir', 'role' => 'admin_kasir'],
] as $u) {
    App\Models\User::create([
        'nama' => $u['nama'],
        'username' => $u['username'],
        'password' => 'qa_password_123',
        'role' => $u['role'],
    ]);
}

// Buat produk uji QA
$p1 = App\Models\Product::create([
    'nama_produk' => 'Roti Coklat QA',
    'harga' => 10000,
    'kategori' => 'Roti',
    'deskripsi' => 'Roti coklat uji QA dengan foto',
    'foto_produk' => $seedPhotoRel,
]);
App\Models\Stock::create(['product_id' => $p1->id, 'jumlah' => 20, 'satuan' => 'pcs', 'keterangan' => 'Stok QA']);

$p2 = App\Models\Product::create([
    'nama_produk' => 'Roti Terbatas QA',
    'harga' => 12000,
    'kategori' => 'Pastry',
    'deskripsi' => 'Stok terbatas 2 pcs',
    'foto_produk' => null,
]);
App\Models\Stock::create(['product_id' => $p2->id, 'jumlah' => 2, 'satuan' => 'pcs', 'keterangan' => 'Stok terbatas']);

$p3 = App\Models\Product::create([
    'nama_produk' => 'Roti Habis QA',
    'harga' => 8000,
    'kategori' => 'Donat',
    'deskripsi' => 'Stok kosong',
    'foto_produk' => null,
]);
App\Models\Stock::create(['product_id' => $p3->id, 'jumlah' => 0, 'satuan' => 'pcs', 'keterangan' => 'Habis']);

$p4 = App\Models\Product::create([
    'nama_produk' => 'Produk Lainnya QA',
    'harga' => 15000,
    'kategori' => 'Lainnya',
    'deskripsi' => 'Produk kategori Lainnya',
    'foto_produk' => null,
]);
App\Models\Stock::create(['product_id' => $p4->id, 'jumlah' => 10, 'satuan' => 'box', 'keterangan' => 'Stok lainnya']);

echo "Seeded QA DB successfully.\n";
