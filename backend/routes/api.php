<?php

use App\Http\Controllers\Api\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\EnquiryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/brands', [BrandController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::post('/enquiries', [EnquiryController::class, 'store']);

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('admin/categories', AdminCategoryController::class)->except(['create', 'edit']);
    Route::apiResource('admin/brands', AdminBrandController::class)->except(['create', 'edit']);
    Route::apiResource('admin/products', AdminProductController::class)->except(['create', 'edit']);
});

Route::middleware(['auth:sanctum', 'role:admin,sales'])->group(function () {
    Route::get('admin/enquiries', [AdminEnquiryController::class, 'index']);
    Route::get('admin/enquiries/{enquiry}', [AdminEnquiryController::class, 'show']);
    Route::match(['put', 'patch'], 'admin/enquiries/{enquiry}', [AdminEnquiryController::class, 'update']);
});
