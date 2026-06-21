@extends('layouts.app')

@section('title', 'Chi tiết bài viết')

@section('content')
    <div class="card mt-4">
        <div class="card-body">
            <h1 class="card-title">{{ $article['title'] }}</h1>
            <p class="card-text text-muted">Mã ID bài viết: {{ $article['id'] }}</p>
            <hr>
            <a href="{{ url('/articles') }}" class="btn btn-primary">⬅ Quay lại danh sách</a>
        </div>
    </div>
@endsection
