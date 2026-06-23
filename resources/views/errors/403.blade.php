@extends('layouts.app')
@section('title', 'Không có quyền truy cập')
@section('content')
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-muted">403</h1>
    <h3 class="text-muted mb-4">Bạn không có quyền thực hiện thao tác này</h3>
    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Quay lại an toàn</a>
</div>
@endsection
