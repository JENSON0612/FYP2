<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ARmodelController;
use App\Http\Controllers\AdminController;

Route::get('/', [App\Http\Controllers\ProductController::class, 'showHome'])->name('home');

// Public routes (no authentication required)
Route::get('/furniture', [App\Http\Controllers\ProductController::class, 'showFurniture'])->name('furniture');
Route::get('/product/{id}', [App\Http\Controllers\ProductController::class, 'show'])->name('product.details');
Route::get('/about-us', [App\Http\Controllers\ProductController::class, 'showAboutUs'])->name('about.us');
Route::get('/cart', [App\Http\Controllers\ProductController::class, 'showCart'])->name('cart.show');
Route::get('/booking-appointment', [App\Http\Controllers\ProductController::class, 'showBookingAppointment'])->name('booking.appointment');

// Cart functionality (public)
Route::post('/cart/add/{id}', [App\Http\Controllers\ProductController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{id}', [App\Http\Controllers\ProductController::class, 'removeFromCart'])->name('cart.remove');

// AR Model (public)
Route::match(['GET', 'POST'], '/ar-model', [ARmodelController::class, 'showARModel'])->name('ar.model');

// AI Auto Design (public)
Route::get('/ai-auto-design', [App\Http\Controllers\AIAutoDesignController::class, 'showAIAutoDesign'])->name('ai.auto.design');
Route::post('/ai-auto-design/analyze', [App\Http\Controllers\AIAutoDesignController::class, 'analyzeRoom'])->name('ai.auto.design.analyze');
Route::post('/ai-auto-design/save', [App\Http\Controllers\AIAutoDesignController::class, 'saveDesign'])->name('ai.auto.design.save');

// Admin authentication routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login.show');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// User appointment routes (public)
Route::post('/user-info', [App\Http\Controllers\ProductController::class, 'showUserInfoForm'])->name('user.info');
Route::post('/agreement-pdf', [App\Http\Controllers\ProductController::class, 'generateAgreementPDF'])->name('agreement.pdf');

// Protected admin routes (require authentication)
Route::middleware(['admin'])->group(function () {
    Route::get('/uploadProduct', [App\Http\Controllers\ProductController::class, 'showUploadForm'])->name('uploadProduct');
    Route::post('/uploadProduct', [App\Http\Controllers\ProductController::class, 'add'])->name('uploadProduct.submit');
    Route::get('/productManagement',[App\Http\Controllers\productController::class, 'viewProductManagement'])->name('productManagement');
    Route::get('/product/{id}/edit', [App\Http\Controllers\ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/{id}/update', [App\Http\Controllers\ProductController::class, 'update'])->name('product.update');
    Route::delete('/product/{id}', [App\Http\Controllers\ProductController::class, 'destroy'])->name('product.delete');
    Route::get('/displayProductDetail',[App\Http\Controllers\productController::class, 'displayProductDetail'])->name('displayProductDetail');
    Route::get('/appointments', [App\Http\Controllers\ProductController::class, 'viewAppointments'])->name('appointments');
    Route::patch('/appointments/{id}/status', [App\Http\Controllers\ProductController::class, 'updateAppointmentStatus'])->name('appointments.update-status');
});

