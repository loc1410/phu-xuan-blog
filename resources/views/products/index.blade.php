@extends('layouts.app')

@section('title', 'Danh sách xe đang bán')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Danh sách xe đang bán</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Đăng tin mới</a>
    </div>

    <div class="row g-4">
        @forelse ($cars as $car)
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $loop->iteration }}. {{ $car->title }}</h5>
                        <p class="card-text text-danger fw-bold">Giá: {{ $car->price }}</p>
                        <x-badge :status="$car->status" />
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('products.show', $car->id) }}" class="btn btn-outline-dark w-100">Xem chi tiết</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Chưa có tin đăng bán xe nào trên hệ thống.</div>
            </div>
        @endforelse
    </div>
@endsection
