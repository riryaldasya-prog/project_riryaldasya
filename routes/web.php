<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MaintenanceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route test database
Route::get('/test-db', function() {
    try {
        // Cek koneksi
        $pdo = DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        
        // Cek tabel
        $tables = DB::select('SHOW TABLES');
        
        return response()->json([
            'status' => 'success',
            'database' => $dbName,
            'tables' => array_map('current', $tables),
            'message' => '✅ Koneksi database berhasil!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
});

// Route untuk test env
Route::get('/check-env', function() {
    return [
        'DB_DATABASE' => env('DB_DATABASE'),
        'DB_HOST' => env('DB_HOST'),
        'DB_USERNAME' => env('DB_USERNAME'),
        'DB_PASSWORD' => env('DB_PASSWORD') ? '****' : 'kosong',
        'DB_CONNECTION' => env('DB_CONNECTION'),
    ];
});

Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Route yang membutuhkan auth
Route::middleware(['auth.session'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::get('/maintenances', [MaintenanceController::class, 'index'])->name('maintenances.index');
    Route::get('/maintenances/create', [MaintenanceController::class, 'create'])->name('maintenances.create');
    Route::post('/maintenances', [MaintenanceController::class, 'store'])->name('maintenances.store');
});

// Route test
Route::get('/test', function () {
    return 'Route berjalan!';
});