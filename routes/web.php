<?php

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ProductController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;


// ===============web route=====================
Route::get('/', function () {
    return view('web.pages.home');
});
Route::get('/shop', function () {
    return view('web.pages.shop');
});

Route::get('/about', [AboutController::class,'index']);




// =====================Admin===========================

Route::prefix('admin')->name('admin.')->group(function(){
    Route::middleware('guest')->group(function (){
        Route::get('/login', [LoginController::class, 'login'])->name('login');
        Route::post('/login-exc', [LoginController::class, 'loginExecution'])->name('login-exc');
    });

    Route::middleware('admin')->group(function(){
        Route::get('/logout', [LoginController::class, 'logoutExecution'])->name('logout');
        // Admin/CategoryController
        Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
        Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
        Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
        Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
        Route::post('/category/update', [CategoryController::class, 'update'])->name('category.update');
        Route::get('/category/{id}/delete', [CategoryController::class, 'delete'])->name('category.delete');
    
    
        // Admin/productController
        Route::get('/product', [ProductController::class, 'index'])->name('product.index');
        Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
        Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
        Route::post('/product/update', [ProductController::class, 'update'])->name('product.update');
        Route::get('/product/{id}/delete', [ProductController::class, 'delete'])->name('product.delete');
    
        
        Route::get('/home', function () {
            return view('admin.dashboard');
        })->name('home');
        Route::get('/hero', function () {
            return view('hero.index');
        });
    });

});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
