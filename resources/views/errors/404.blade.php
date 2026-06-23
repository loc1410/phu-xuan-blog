@extends('layouts.app')
@section('title', 'Không tìm thấy trang')
@section('content')
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-muted">404</h1>
    <h3 class="text-muted mb-4">Không tìm thấy trang bạn yêu cầu</h3>
    <p class="text-muted mb-4">Mẫu xe có thể đã bị xóa hoặc đường dẫn không chính xác.</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Về danh sách xe</a>
</div>
@endsection
