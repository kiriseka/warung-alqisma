<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', \App\Livewire\Auth\Login::class)->name('login');
});

// Authenticated App Routes
Route::middleware('auth')->group(function () {

    // Redirect root '/' to '/pos'
    Route::get('/', function () {
        return redirect()->route('pos');
    })->name('home');

    // Logout Route
    Route::post('/logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');

    // Module 4: Livewire POS (Cashier & Supervisor)
    Route::get('/pos', \App\Livewire\Pos\Index::class)->name('pos');

    // Module 3: Branch Inventory
    Route::get('/inventory/store-products', \App\Livewire\Inventory\StoreProducts::class)->name('inventory.store-products');

    // Module 6: Buying / Kulakan Transactions
    Route::get('/buying', \App\Livewire\Buying\Index::class)->name('buying.index');

    // Inter-Store Stock Transfers
    Route::prefix('transfers')->name('transfers.')->group(function () {
        Route::get('/', \App\Livewire\Transfers\Index::class)->name('index');
        Route::get('/create', \App\Livewire\Transfers\Create::class)->name('create');
        Route::get('/{transfer}', \App\Livewire\Transfers\Show::class)->name('show');
    });

    // Module 5: Reports (Super Admin & Supervisor)
    Route::middleware(RoleMiddleware::class.':super_admin,supervisor')->group(function () {
        Route::get('/reports', \App\Livewire\Reports\Index::class)->name('reports');
    });

    // Module 2: Master Data (Super Admin Only)
    Route::middleware(RoleMiddleware::class.':super_admin')->prefix('master')->name('master.')->group(function () {
        Route::get('/stores', \App\Livewire\Master\Stores::class)->name('stores');
        Route::get('/users', \App\Livewire\Master\Users::class)->name('users');
        Route::get('/suppliers', \App\Livewire\Master\Suppliers::class)->name('suppliers');
        Route::get('/categories', \App\Livewire\Master\Categories::class)->name('categories');
        Route::get('/products', \App\Livewire\Master\Products::class)->name('products');
    });
});
