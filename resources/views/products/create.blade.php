@extends('layouts.app')

@section('title', 'Đăng bán xe mới')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Danh sách xe</a></li>
                    <li class="breadcrumb-item active">Đăng bán xe mới</li>
                </ol>
            </nav>

            <div class="card shadow">
                <div class="card-header bg-dark text-white d-flex align-items-center gap-2">
                    <span style="font-size:1.3rem;">🚗</span>
                    <h4 class="mb-0">Đăng tin bán xe</h4>
                </div>

                <div class="card-body p-4">

                    {{-- Hiển thị lỗi validation nếu có --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('products.store') }}" method="POST" novalidate>
                        @csrf

                        {{-- Tên dòng xe --}}
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">
                                Tên dòng xe <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                placeholder="VD: Hyundai Accent 2022"
                                value="{{ old('title') }}"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Giá xe --}}
                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold">
                                Giá bán <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input
                                    type="text"
                                    id="price"
                                    name="price"
                                    class="form-control @error('price') is-invalid @enderror"
                                    placeholder="VD: 750 Triệu"
                                    value="{{ old('price') }}"
                                    required
                                >
                                <span class="input-group-text">VNĐ</span>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Hàng 2 cột: Hãng xe & Năm sản xuất --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="brand" class="form-label fw-semibold">Hãng xe</label>
                                <select id="brand" name="brand" class="form-select">
                                    <option value="" disabled {{ old('brand') ? '' : 'selected' }}>-- Chọn hãng --</option>
                                    @foreach (['Honda','Toyota','Ford','Mazda','Hyundai','Kia','VinFast','Mercedes-Benz','BMW','Mitsubishi','Audi','Suzuki'] as $brand)
                                        <option value="{{ $brand }}" {{ old('brand') == $brand ? 'selected' : '' }}>
                                            {{ $brand }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="year" class="form-label fw-semibold">Năm sản xuất</label>
                                <select id="year" name="year" class="form-select">
                                    <option value="" disabled {{ old('year') ? '' : 'selected' }}>-- Chọn năm --</option>
                                    @for ($y = 2025; $y >= 2010; $y--)
                                        <option value="{{ $y }}" {{ old('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        {{-- Tình trạng xe --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tình trạng xe <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="status"
                                        id="status_new"
                                        value="Mới 100%"
                                        {{ old('status', 'Mới 100%') == 'Mới 100%' ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="status_new">
                                        <span class="badge bg-success">Mới 100%</span>
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="status"
                                        id="status_used"
                                        value="Đã qua sử dụng"
                                        {{ old('status') == 'Đã qua sử dụng' ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="status_used">
                                        <span class="badge bg-warning text-dark">Đã qua sử dụng</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Số km đã đi --}}
                        <div class="mb-3">
                            <label for="km" class="form-label fw-semibold">Số km đã đi</label>
                            <div class="input-group">
                                <input
                                    type="number"
                                    id="km"
                                    name="km"
                                    class="form-control"
                                    placeholder="VD: 35000"
                                    value="{{ old('km', 0) }}"
                                    min="0"
                                >
                                <span class="input-group-text">km</span>
                            </div>
                            <div class="form-text">Nhập 0 nếu là xe mới chưa qua sử dụng.</div>
                        </div>

                        {{-- Mô tả chi tiết --}}
                        <div class="mb-4">
                            <label for="body" class="form-label fw-semibold">Mô tả chi tiết</label>
                            <textarea
                                id="body"
                                name="body"
                                class="form-control"
                                rows="4"
                                placeholder="Nhập thông tin tình trạng xe, lịch sử bảo dưỡng, phụ kiện đi kèm..."
                            >{{ old('body') }}</textarea>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success px-4">
                                ✅ Đăng tin ngay
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4">
                                ← Hủy bỏ
                            </a>
                        </div>

                    </form>
                </div>{{-- end card-body --}}
            </div>{{-- end card --}}

        </div>
    </div>
@endsection
