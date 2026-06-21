@extends('layouts.app')
@section('title', 'Thêm sản phẩm')
@section('content')
    <h2>Thêm sản phẩm mới</h2>
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Nhập tên sản phẩm">
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
@endsection
