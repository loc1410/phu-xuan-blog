<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 1. Tạo mảng dữ liệu giả
        $articles = ['Bài viết số 1', 'Bài viết số 2', 'Bài viết số 3'];
        
        // 2. Trả về view và truyền biến sang
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // 1. Tạo mảng dữ liệu cho 1 bài viết cụ thể
        $article = ['id' => $id, 'title' => 'Nội dung chi tiết của bài viết số ' . $id];
        
        // 2. Trả về view chi tiết
        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}