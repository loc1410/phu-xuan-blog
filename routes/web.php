<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController; // <-- Thêm dòng này

// Thay thế route trang chủ cũ bằng dòng này
Route::get('/', [BlogController::class, 'index']);

// Giữ nguyên trang giới thiệu đã làm ở Lab 2
Route::get('/about', function () {
    return '<h1>Về chúng tôi</h1><p>Đại học Phú Xuân</p>';
});
