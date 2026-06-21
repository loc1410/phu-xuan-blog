<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        // Khởi tạo một mảng dữ liệu bài viết ảo (mock data) để test
        $posts = [
            [
                'title' => 'Bài viết đầu tiên', 
                'content' => 'Chào mừng đến với blog bằng Laravel!'
            ],
            [
                'title' => 'Làm chủ Artisan CLI', 
                'content' => 'Artisan giúp tiết kiệm rất nhiều thời gian code.'
            ],
        ];

        // Trả về giao diện (View) và truyền mảng dữ liệu $posts sang
        return view('posts.index', compact('posts'));
    }
}