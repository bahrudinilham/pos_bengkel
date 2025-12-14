<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Redirect root to dashboard if authenticated, otherwise to login
Route::get('/', function () {
    return auth()->check() 
        ? redirect()->route('dashboard') 
        : redirect()->route('login');
});

// Dashboard - requires authentication
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Profile routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // =========================================================================
    // MASTER DATA MANAGEMENT - Admin Only
    // =========================================================================
    Route::middleware(['role:admin'])->group(function () {
        // Categories CRUD
        Route::resource('categories', CategoryController::class);
        
        // Products CRUD
        Route::resource('products', ProductController::class);
        
        // Services CRUD
        Route::resource('services', ServiceController::class);
        
        // Mechanics CRUD
        Route::resource('mechanics', MechanicController::class);
    });

    // =========================================================================
    // CUSTOMER & VEHICLE MANAGEMENT - Admin & Cashier
    // =========================================================================
    Route::resource('customers', CustomerController::class);
    Route::resource('vehicles', VehicleController::class);
    
    // Vehicle service history
    Route::get('/vehicles/{vehicle}/history', [VehicleController::class, 'history'])
        ->name('vehicles.history');

    // =========================================================================
    // POS TRANSACTIONS - Admin & Cashier
    // =========================================================================
    Route::resource('transactions', TransactionController::class)->only([
        'index', 'create', 'store', 'show'
    ]);
    
    // Transaction additional routes
    Route::get('/transactions/{transaction}/invoice', [TransactionController::class, 'invoice'])
        ->name('transactions.invoice');
    Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])
        ->name('transactions.print');
    Route::post('/transactions/{transaction}/cancel', [TransactionController::class, 'cancel'])
        ->name('transactions.cancel')
        ->middleware('role:admin'); // Only admin can cancel

    // =========================================================================
    // REPORTS - Admin Only
    // =========================================================================
    Route::middleware(['role:admin'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('/stock', [ReportController::class, 'stock'])->name('stock');
        Route::get('/mechanics', [ReportController::class, 'mechanics'])->name('mechanics');
    });

    // =========================================================================
    // API ENDPOINTS FOR AJAX (POS Interface)
    // =========================================================================
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
        Route::get('/services/search', [ServiceController::class, 'search'])->name('services.search');
        Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');
        Route::get('/vehicles/search/{licensePlate}', [VehicleController::class, 'searchByPlate'])
            ->name('vehicles.search');
    });
});

require __DIR__.'/auth.php';
