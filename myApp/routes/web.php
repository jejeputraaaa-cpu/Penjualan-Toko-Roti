
<?php

use App\Http\Controllers\OnlineOrderAdminController;
use App\Http\Controllers\OnlineOrderController;
use App\Http\Controllers\StoreProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\SalesReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $user = Auth::user();

    if ($user) {
        return redirect()->route(match ($user->role) {
            'owner' => 'owner.dashboard',
            'admin_kasir', 'admin', 'kasir' => 'admin.dashboard',
            default => 'login',
        });
    }

    return view('landing');
})->name('home');
// PESANAN ONLINE (TANPA LOGIN)
Route::get('/pesan', [OnlineOrderController::class, 'index'])
    ->name('online.index');

Route::get('/checkout', [OnlineOrderController::class, 'checkout'])
    ->name('online.checkout');

Route::post('/checkout', [OnlineOrderController::class, 'storeOrder'])
    ->name('online.checkout.store');

Route::post('/keranjang/tambah', [OnlineOrderController::class, 'addToCart'])
    ->name('online.cart.add');

Route::get('/keranjang', [OnlineOrderController::class, 'cart'])
    ->name('online.cart');

Route::put('/keranjang/{id}', [OnlineOrderController::class, 'updateCart'])
    ->name('online.cart.update');

Route::delete('/keranjang/{id}', [OnlineOrderController::class, 'removeFromCart'])
    ->name('online.cart.remove');

/*
|--------------------------------------------------------------------------
| Login dan Logout
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Admin / Kasir
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin_kasir'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard.index');
        })->name('dashboard');

        Route::get('/profil', [AuthController::class, 'profile'])
            ->name('profile');

        // Data Produk
        Route::resource('produk', ProductController::class)
            ->parameters(['produk' => 'product'])
            ->names('products');

        // Kasir Offline
        Route::get('/kasir', [SaleController::class, 'create'])
            ->name('sales.create');

        Route::post('/kasir', [SaleController::class, 'store'])
            ->name('sales.store');
        // Pesanan Online
        Route::get('/pesanan-online', [OnlineOrderAdminController::class, 'index'])
            ->name('orders.index');
        Route::get('/pesanan-online/{sale}/bukti', [OnlineOrderAdminController::class, 'proof'])
            ->name('orders.proof');
        Route::post('/pesanan-online/{sale}/verifikasi', [OnlineOrderAdminController::class, 'verify'])
    ->name('orders.verify');

Route::post('/pesanan-online/{sale}/tolak', [OnlineOrderAdminController::class, 'reject'])
    ->name('orders.reject');
        // Riwayat Penjualan
        Route::get('/penjualan', [SaleController::class, 'history'])
            ->name('sales.history');

        Route::get('/penjualan/{sale}', [SaleController::class, 'show'])
            ->name('sales.show');

        Route::get('/penjualan/{sale}/struk', [SaleController::class, 'receipt'])
            ->name('sales.receipt');

        // Laporan Penjualan khusus Admin / Kasir
        Route::get('/laporan-penjualan', [SalesReportController::class, 'index'])
            ->name('reports');
    });

/*
|--------------------------------------------------------------------------
| Dashboard Owner
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard.owner');
        })->name('dashboard');

        // Profil Toko
        Route::get('/profil-toko', [StoreProfileController::class, 'edit'])
            ->name('profile');

        Route::put('/profil-toko', [StoreProfileController::class, 'update'])
            ->name('profile.update');

        // Manajemen Pengguna
        Route::get('/users', [UserManagementController::class, 'index'])
            ->name('users');

        Route::get('/users/create', [UserManagementController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserManagementController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserManagementController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
            ->name('users.destroy');

        // Laporan Penjualan khusus Owner
        Route::get('/laporan-penjualan', [SalesReportController::class, 'index'])
            ->name('reports');
    });
