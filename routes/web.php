<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController; // <-- THÊM DÒNG NÀY Ở TRÊN CÙNG
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
// Định nghĩa các route cơ bản và đặt tên
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return 'Trang giới thiệu';
})->name('about');

Route::get('/contact', function () {
    return 'Trang liên hệ';
})->name('contact');

// Tạo nhóm Route cho phần Shop với prefix 'shop'
Route::prefix('shop')->group(function () {
    Route::get('/products', function () {
        return 'Danh sách sản phẩm';
    })->name('shop.products');

    Route::get('/cart', function () {
        return 'Giỏ hàng của bạn';
    })->name('shop.cart');      
});

// Đăng ký Resource Route cho Articles
Route::resource('articles', ArticleController::class); // <-- THÊM DÒNG NÀY Ở DƯỚI CÙNG
Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);
Route::resource('users', UserController::class);

