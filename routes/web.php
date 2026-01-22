<?php

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController; // Tambahkan ini
use App\Http\Controllers\SupplierController; // Tambahkan ini

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard & Mutation
    Route::get('/dashboard', [InventoryController::class, 'index'])->name('dashboard');
    
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/inventory/item', [InventoryController::class, 'storeItem'])->name('inventory.item.store');
    
    Route::post('/inventory/mutation', [InventoryController::class, 'storeMutation'])->name('inventory.mutation');
    Route::delete('/inventory/item/{item}', [InventoryController::class, 'destroyItem'])->name('inventory.item.delete');
    
    Route::get('/inventory/audit-trail', [InventoryController::class, 'auditTrail'])->name('inventory.audit-trail');
    
    // Fitur Export PDF
    Route::get('/inventory/export-pdf', [InventoryController::class, 'exportPDF'])->name('inventory.export-pdf');

    Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'update']);
    Route::resource('suppliers', SupplierController::class)->only(['index', 'store', 'destroy']);
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';