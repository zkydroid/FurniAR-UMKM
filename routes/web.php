<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\ArCatalogController;
use App\Http\Controllers\ArSessionController;
use App\Http\Controllers\EditorController;
use App\Http\Controllers\EditorPackageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::post('/api/ar-sessions', [ArSessionController::class, 'store'])->name('api.ar-sessions.store');

Route::get('/ar/katalog', [ArCatalogController::class, 'index'])->name('ar.catalog');

Route::get('/editor', [EditorController::class, 'index'])->name('editor.index');
Route::post('/editor/paket', [EditorPackageController::class, 'store'])->middleware('throttle:10,1')->name('editor.package.store');
Route::get('/editor/paket/{token}', [EditorPackageController::class, 'show'])->name('editor.package.show');

Route::get('/survey/{product?}', [SurveyController::class, 'create'])->name('survey.create');
Route::post('/survey', [SurveyController::class, 'store'])->name('survey.store');

// Admin authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin/export-csv', [AdminProductController::class, 'exportCsv'])->name('admin.export-csv');
    Route::resource('/admin/products', AdminProductController::class)
        ->except(['show'])
        ->names('admin.products');
});
