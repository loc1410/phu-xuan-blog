@extends('layouts.app')

@section('title', 'Danh sách Bài viết')

@section('content')
    <h1 class="mb-4">Danh sách Bài viết</h1>
    <ul class="list-group">
        @foreach($articles as $key => $article)
            <li class="list-group-item">
                <a href="{{ url('/articles/' . ($key + 1)) }}" class="text-decoration-none">
                    {{ $article }}
                </a>
            </li>
        @endforeach
    </ul>
@endsection