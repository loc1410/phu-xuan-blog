@extends('layouts.app')
@section('title', 'Chi tiết sản phẩm')
@section('content')
    <h2>Chi tiết sản phẩm</h2>
    <div class="card">
        <div class="card-body">
            <p>{{ $item }}</p>
        </div>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-secondary mt-3">Quay lại danh sách</a>
@endsection
