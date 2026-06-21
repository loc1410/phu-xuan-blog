@extends('layouts.app')
@section('title', 'Sản phẩm')
@section('content')
    <h2>Danh sách Sản phẩm</h2>
    <a href="{{ route('products.create') }}" class="btn btn-success mb-3">Thêm mới +</a>
    <ul class="list-group">
        @foreach($products as $key => $product)
            <li class="list-group-item">
                <a href="{{ route('products.show', $key + 1) }}">{{ $product }}</a>
            </li>
        @endforeach
    </ul>
@endsection
