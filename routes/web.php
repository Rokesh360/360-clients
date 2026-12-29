<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\IndustryController;
use App\Models\Category;
use App\Models\Client;
use App\Models\Industry;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'industryCount' => Industry::count(),
            'categoryCount' => Category::count(),
            'clientCount' => Client::count(),
        ]);
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('industries/template', [IndustryController::class, 'template'])->name('industries.template');
    Route::post('industries/import', [IndustryController::class, 'import'])->name('industries.import');
    Route::resource('industries', IndustryController::class)->except(['show']);
    Route::get('categories/template', [CategoryController::class, 'template'])->name('categories.template');
    Route::post('categories/import', [CategoryController::class, 'import'])->name('categories.import');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::get('clients/template', [ClientController::class, 'template'])->name('clients.template');
    Route::post('clients/import', [ClientController::class, 'import'])->name('clients.import');
    Route::get('clients/export', [ClientController::class, 'export'])->name('clients.export');
    Route::resource('clients', ClientController::class)->except(['show']);
});
