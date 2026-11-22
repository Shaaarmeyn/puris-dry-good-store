
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\UserController;
// HOMEPAGE
Route::view('/', 'home')->name('home');

Route::middleware('auth')->group(function () {

    // ADMIN DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin')
        ->name('dashboard');

    // STAFF DASHBOARD
    Route::get('/staff/dashboard', [StaffDashboardController::class, 'index'])
        ->middleware('role:staff')
        ->name('staff.dashboard');

    // ADMIN PRODUCT MANAGEMENT
    Route::resource('products', ProductController::class)
        ->except(['index', 'show'])
        ->middleware('role:admin');

    // PRODUCT LIST AND DETAILS
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->name('products.show');

    // ADMIN CATEGORY MANAGEMENT
    Route::resource('categories', CategoryController::class)
        ->middleware('role:admin');

    // ADMIN STOCK MOVEMENTS
    Route::middleware('role:admin')->group(function () {

        Route::get('/stock-movements', [StockMovementController::class, 'index'])
            ->name('stock-movements.index');

        Route::get('/stock-movements/create', [StockMovementController::class, 'create'])
            ->name('stock-movements.create');

        Route::post('/stock-movements', [StockMovementController::class, 'store'])
            ->name('stock-movements.store');

    });

    // ADMIN REPORTS
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('role:admin')
        ->name('reports.index');

    // ACTIVITY LOGS
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('role:admin')
        ->name('activity-logs.index');
        // ADMIN USER MANAGEMENT
Route::resource('users', UserController::class)
    ->except(['show'])
    ->middleware('role:admin');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// AUTH ROUTES
require __DIR__.'/auth.php';

// CSV EXPORT
Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])
    ->middleware(['auth', 'role:admin'])
    ->name('reports.export.csv');

    // SALES MANAGEMENT - ADMIN AND STAFF
   Route::middleware(['auth', 'role:admin,staff'])->group(function () {
        Route::get('/sales', [SalesController::class, 'index'])
            ->name('sales.index');

        Route::get('/sales/create', [SalesController::class, 'create'])
            ->name('sales.create');

        Route::post('/sales', [SalesController::class, 'store'])
            ->name('sales.store');

        Route::get('/sales/{sale}', [SalesController::class, 'show'])
            ->name('sales.show');
    });
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
    ->name('users.toggle-status')
   ->middleware(['auth', 'role:admin']);