@extends('layouts.app')

@section('title', $car->title . ' — Chi tiết xe')

@section('content')

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Danh sách xe</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $car->title }}</li>
        </ol>
    </nav>

    <div class="row g-4">

        {{-- ===== CỘT TRÁI: Ảnh + Người bán ===== --}}
        <div class="col-lg-5">

            {{-- Khung ảnh xe (placeholder gradient) --}}
            <div class="card border-0 shadow overflow-hidden" style="border-radius:16px;">
                <div class="position-relative" style="background: linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%); height:300px; display:flex; align-items:center; justify-content:center;">
                    <div class="text-center text-white">
                        <div style="font-size:5rem;">🚗</div>
                        <div class="fw-bold fs-5 mt-2">{{ $car->brand }}</div>
                        <div class="text-white-50">{{ $car->year }}</div>
                    </div>
                    {{-- Badge trạng thái nổi --}}
                    <div class="position-absolute top-0 end-0 m-3">
                        <x-badge :status="$car->status" />
                    </div>
                </div>

                {{-- Thông số nhanh bên dưới ảnh --}}
                <div class="card-body p-0">
                    <div class="row g-0 text-center border-top">
                        <div class="col-3 py-3 border-end">
                            <div class="text-muted small">Năm SX</div>
                            <div class="fw-bold">{{ $car->year }}</div>
                        </div>
                        <div class="col-3 py-3 border-end">
                            <div class="text-muted small">Số km</div>
                            <div class="fw-bold">{{ is_numeric($car->km) ? number_format($car->km) : $car->km }}</div>
                        </div>
                        <div class="col-3 py-3 border-end">
                            <div class="text-muted small">Nhiên liệu</div>
                            <div class="fw-bold">{{ $car->fuel }}</div>
                        </div>
                        <div class="col-3 py-3">
                            <div class="text-muted small">Chỗ ngồi</div>
                            <div class="fw-bold">{{ $car->seats }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card người bán --}}
            <div class="card shadow-sm mt-3" style="border-radius:12px;">
                <div class="card-header bg-dark text-white fw-semibold" style="border-radius:12px 12px 0 0;">
                    👤 Thông tin người bán
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold"
                             style="width:50px;height:50px;font-size:1.3rem;">
                            {{ mb_substr($car->seller, 0, 1) }}
                        </div>
                        <div>
                            <div class="fw-bold">{{ $car->seller }}</div>
                            <div class="text-muted small">📍 {{ $car->location }}</div>
                        </div>
                    </div>
                    <a href="tel:{{ $car->phone }}" class="btn btn-success w-100 mb-2">
                        📞 {{ $car->phone }}
                    </a>
                    <button class="btn btn-outline-primary w-100">
                        💬 Nhắn tin hỏi mua
                    </button>
                </div>
            </div>

        </div>

        {{-- ===== CỘT PHẢI: Thông tin chi tiết ===== --}}
        <div class="col-lg-7">

            {{-- Tiêu đề & giá --}}
            <h1 class="fw-bold mb-1" style="font-size:1.7rem;">{{ $car->title }}</h1>

            {{-- Rating sao --}}
            <div class="mb-2">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($i <= $car->rating)
                        <span class="text-warning">★</span>
                    @else
                        <span class="text-muted">★</span>
                    @endif
                @endfor
                <span class="text-muted small ms-1">({{ $car->rating }}/5)</span>
            </div>

            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="display-6 fw-bold text-danger">{{ $car->price }}</span>
                <x-badge :status="$car->status" />
            </div>

            {{-- Thông số kỹ thuật --}}
            <div class="card border-0 bg-light mb-4" style="border-radius:12px;">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-uppercase text-muted" style="letter-spacing:.05em; font-size:.8rem;">
                        ⚙️ Thông số kỹ thuật
                    </h6>
                    <div class="row g-2">
                        @php
                            $specs = [
                                ['icon'=>'🏷️', 'label'=>'Hãng xe',     'value'=> $car->brand],
                                ['icon'=>'📅', 'label'=>'Năm SX',      'value'=> $car->year],
                                ['icon'=>'⛽', 'label'=>'Nhiên liệu',   'value'=> $car->fuel],
                                ['icon'=>'⚙️', 'label'=>'Hộp số',      'value'=> $car->transmission],
                                ['icon'=>'🎨', 'label'=>'Màu sắc',     'value'=> $car->color],
                                ['icon'=>'💺', 'label'=>'Số chỗ',      'value'=> $car->seats . ' chỗ'],
                                ['icon'=>'🛣️', 'label'=>'Số km đã đi', 'value'=> is_numeric($car->km) ? number_format($car->km) . ' km' : $car->km],
                                ['icon'=>'📍', 'label'=>'Khu vực',     'value'=> $car->location],
                            ];
                        @endphp
                        @foreach ($specs as $spec)
                            <div class="col-6">
                                <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                                    <span>{{ $spec['icon'] }}</span>
                                    <div>
                                        <div class="text-muted" style="font-size:.75rem;">{{ $spec['label'] }}</div>
                                        <div class="fw-semibold" style="font-size:.9rem;">{{ $spec['value'] }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Mô tả chi tiết --}}
            <div class="card border-0 border-start border-4 border-dark bg-light mb-4" style="border-radius:0 12px 12px 0;">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">📋 Mô tả từ người bán</h6>
                    <p class="text-muted mb-0" style="line-height:1.8;">{{ $car->description }}</p>
                </div>
            </div>

            {{-- Cam kết --}}
            <div class="row g-2 mb-4">
                <div class="col-4 text-center">
                    <div class="bg-success bg-opacity-10 rounded-3 p-3">
                        <div class="fs-4">✅</div>
                        <div class="small fw-semibold text-success">Kiểm định chất lượng</div>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                        <div class="fs-4">📄</div>
                        <div class="small fw-semibold text-primary">Giấy tờ đầy đủ</div>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                        <div class="fs-4">🔄</div>
                        <div class="small fw-semibold text-warning">Hỗ trợ sang tên</div>
                    </div>
                </div>
            </div>

            {{-- Buttons điều hướng --}}
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('products.create') }}" class="btn btn-primary px-4">
                    + Đăng tin xe khác
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4">
                    ⬅ Quay lại danh sách
                </a>
            </div>

        </div>
    </div>

@endsection
