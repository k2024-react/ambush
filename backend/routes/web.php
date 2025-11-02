<?php

use App\Livewire\Admin\Brands\ManageBrands;
use App\Livewire\Admin\Categories\ManageCategories;
use App\Livewire\Admin\Enquiries\ManageEnquiries;
use App\Livewire\Admin\Products\ProductForm;
use App\Livewire\Admin\Products\ProductList;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/categories', ManageCategories::class)->name('admin.categories');
        Route::get('/admin/brands', ManageBrands::class)->name('admin.brands');
        Route::get('/admin/products', ProductList::class)->name('admin.products');
        Route::get('/admin/products/create', ProductForm::class)->name('admin.products.create');
        Route::get('/admin/products/{product}/edit', ProductForm::class)->name('admin.products.edit');
    });

    Route::middleware('role:admin,sales')->group(function () {
        Route::get('/admin/enquiries', ManageEnquiries::class)->name('admin.enquiries');
    });
});
