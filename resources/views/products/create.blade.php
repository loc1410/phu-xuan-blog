@extends('layouts.app')
@section('title', 'Đăng bán xe mới')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Đăng tin bán xe</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf
                        @include('partials.flash-messages')
                        
                        <div class="mb-3">
                            <label class="form-label">Tên dòng xe <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="VD: Hyundai Accent 2022">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tình trạng</label>
                            <select name="status" class="form-select">
                                <option value="new" {{ old('status') == 'new' ? 'selected' : '' }}>Mới 100%</option>
                                <option value="used" {{ old('status') == 'used' ? 'selected' : '' }}>Đã qua sử dụng</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mô tả chi tiết <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Nhập thông tin tình trạng xe...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">Đăng tin ngay</button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">Hủy bỏ</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
