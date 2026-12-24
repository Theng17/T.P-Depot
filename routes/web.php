<?php

use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Guest — Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

// Authenticated
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/name', [\App\Http\Controllers\ProfileController::class, 'updateName'])->name('profile.updateName');

    Route::middleware('role:admin')->group(function () {
        Route::get('/settings', fn() => 'Settings Page')->name('settings.index');
        Route::get('/reports', fn() => 'Reports Page')->name('reports.index');
    });

    Route::middleware('role:admin,stock_keeper')->group(function () {
        Route::get('/inventory', fn() => 'Inventory Page')->name('inventory.index');
    });

    Route::middleware('role:admin,cashier')->group(function () {
        Route::get('/sales', fn() => 'Sales Page')->name('sales.index');
        Route::get('/customers', fn() => 'Customers Page')->name('customers.index');
    });
});
// Inventory 

Route::middleware('role:admin,stock_keeper')->group(function () {
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{product}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{product}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{product}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
});

Route::middleware(['auth', 'role:admin,stock_keeper'])->group(function () {
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{product}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{product}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{product}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
});

// Restock Option Only  Stock And Admin Can Access

Route::middleware('role:admin,stock_keeper')->group(function () {
    Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{product}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{product}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{product}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

    // ===== បន្ថែម ២ routes នេះសម្រាប់ Restock =====
    Route::get('/inventory/{product}/restock', [InventoryController::class, 'restockForm'])->name('inventory.restock.form');
    Route::post('/inventory/{product}/restock', [InventoryController::class, 'restock'])->name('inventory.restock');
});

// Inventory view + Deactivate toggle — also allowed for Cashier (view-only, can only deactivate/activate)
Route::middleware('role:admin,stock_keeper,cashier')->group(function () {
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/{product}/toggle', [InventoryController::class, 'toggleActive'])->name('inventory.toggle');
});

//History Restock

Route::middleware('role:admin,stock_keeper')->group(function () {
    // ... routes inventory ដែលមាន ...
    Route::get('/inventory/{product}/restock', [InventoryController::class, 'restockForm'])->name('inventory.restock.form');
    Route::post('/inventory/{product}/restock', [InventoryController::class, 'restock'])->name('inventory.restock');

    // ===== បន្ថែម history route =====
    Route::get('/inventory/{product}/history', [InventoryController::class, 'history'])->name('inventory.history');

    // Categories
    Route::post('/categories', [\App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.destroy');
});

//Sale Route 

Route::middleware(['auth', 'role:admin,cashier'])->group(function () {
    Route::get('/pos', [PosController::class, 'index'])->name('pos');
    Route::get('/sales', [PosController::class, 'index'])->name('sales.index');  // ← ភ្ជាប់ /sales ទៅ POS
    Route::post('/sales', [PosController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}/print', [PosController::class, 'print'])->name('sales.print');
});

// Customer Route

Route::middleware(['auth', 'role:admin,cashier'])->group(function () {
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::get('/customers/{customer}/history-json', [CustomerController::class, 'historyJson'])->name('customers.history.json');
    Route::get('/customers/{customer}/history', [CustomerController::class, 'history'])->name('customers.history');
    Route::post('/customers/repay/{sale}', [CustomerController::class, 'repay'])->name('customers.repay');
});

//Report Route

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
});

// Reports view — Admin and Cashier (Cashier can only print Z-Report, not the PDF export)
Route::middleware(['auth', 'role:admin,cashier'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// Z-Report (shift/day closing print) — Admin and Cashier
Route::middleware(['auth', 'role:admin,cashier'])->group(function () {
    Route::get('/reports/z', [ReportController::class, 'zReport'])->name('reports.z');
});


// Admin only — User Management
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
});

use App\Http\Controllers\SettingController;

// Admin only — Settings (រួម User Management)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/users', [SettingController::class, 'storeUser'])->name('settings.users.store');
    Route::delete('/settings/users/{user}', [SettingController::class, 'destroyUser'])->name('settings.users.destroy');
    Route::post('/settings/users/{user}/toggle', [SettingController::class, 'toggleUser'])->name('settings.users.toggle');
    Route::post('/settings/users/{user}/unlock', [SettingController::class, 'unlockUser'])->name('settings.users.unlock');
    Route::post('/settings/users/{user}/lock', [SettingController::class, 'lockUser'])->name('settings.users.lock');
    Route::put('/settings/users/{user}', [SettingController::class, 'updateUser'])->name('settings.users.update');
    Route::post('/settings/tax', [SettingController::class, 'updateTax'])->name('settings.tax.update');
});


// Supplier Route

Route::middleware(['auth', 'role:admin,stock_keeper'])->group(function () {
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
});

// Purchase Route

Route::middleware(['auth', 'role:admin,stock_keeper'])->group(function () {
    Route::get('/purchases', [\App\Http\Controllers\PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('/purchases/create', [\App\Http\Controllers\PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('/purchases', [\App\Http\Controllers\PurchaseController::class, 'store'])->name('purchases.store');
    Route::get('/purchases/{purchase}', [\App\Http\Controllers\PurchaseController::class, 'show'])->name('purchases.show');
    Route::post('/purchases/{purchase}/repay', [\App\Http\Controllers\PurchaseController::class, 'repay'])->name('purchases.repay');
});


// Live refresh: a small fingerprint of the data. Pages reload only when it changes
// (new sale, restock, purchase, repayment, edit or delete).
Route::middleware('auth')->get('/live/version', function () {
    $tables = ['products', 'categories', 'sales', 'purchases', 'customers', 'suppliers', 'debts', 'payments', 'stock_movements'];

    $state = collect($tables)->map(function ($table) {
        $row = \Illuminate\Support\Facades\DB::table($table)
            ->selectRaw('count(*) as c, max(id) as i, max(updated_at) as u')->first();

        return "{$table}:{$row->c}:{$row->i}:{$row->u}";
    })->implode('|');

    return response()->json(['version' => md5($state)]);
})->name('live.version');
