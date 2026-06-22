<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = collect([
            (object)['id' => 1, 'title' => 'Honda CR-V 2023',          'price' => '850 Triệu', 'status' => 'Mới 100%'],
            (object)['id' => 2, 'title' => 'Ford Ranger Wildtrak',      'price' => '900 Triệu', 'status' => 'Đã qua sử dụng'],
            (object)['id' => 3, 'title' => 'Mazda CX-5 Premium',        'price' => '780 Triệu', 'status' => 'Mới 100%'],
            (object)['id' => 4, 'title' => 'Toyota Fortuner Legender',  'price' => '1.2 Tỷ',   'status' => 'Đã qua sử dụng'],
            (object)['id' => 5, 'title' => 'Hyundai Tucson 2024',       'price' => '820 Triệu', 'status' => 'Mới 100%'],
            (object)['id' => 6, 'title' => 'Kia Seltos Luxury',         'price' => '680 Triệu', 'status' => 'Đã qua sử dụng'],
            (object)['id' => 7, 'title' => 'VinFast VF8 Plus',          'price' => '1.05 Tỷ',  'status' => 'Mới 100%'],
            (object)['id' => 8, 'title' => 'Mitsubishi Xpander 2022',   'price' => '560 Triệu', 'status' => 'Đã qua sử dụng'],
            (object)['id' => 9, 'title' => 'Mercedes-Benz C200 2023',   'price' => '1.8 Tỷ',   'status' => 'Mới 100%'],
            (object)['id' => 10,'title' => 'BMW 320i Sport Line',        'price' => '1.5 Tỷ',   'status' => 'Đã qua sử dụng'],
        ]);
        return view('products.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Giả lập data chi tiết từng xe theo id
        $allCars = collect([
            1  => (object)['id'=>1,  'title'=>'Honda CR-V 2023',         'price'=>'850 Triệu', 'status'=>'Mới 100%',        'brand'=>'Honda',        'year'=>2023, 'km'=>0,      'fuel'=>'Xăng',     'transmission'=>'Tự động', 'color'=>'Trắng Ngọc Trai', 'seats'=>5, 'seller'=>'Phú Xuân Auto', 'phone'=>'0234 381 xxxx', 'location'=>'Huế',  'rating'=>5, 'description'=>'Xe nhập khẩu nguyên chiếc, full options, nội thất da cao cấp. Bảo hành chính hãng 5 năm. Chưa qua sử dụng, xuất xưởng tháng 06/2023.'],
            2  => (object)['id'=>2,  'title'=>'Ford Ranger Wildtrak',     'price'=>'900 Triệu', 'status'=>'Đã qua sử dụng',  'brand'=>'Ford',         'year'=>2022, 'km'=>35000, 'fuel'=>'Dầu',      'transmission'=>'Tự động', 'color'=>'Xám Bạc',         'seats'=>5, 'seller'=>'Anh Hoàng',    'phone'=>'0905 xxx xxx',  'location'=>'Đà Nẵng', 'rating'=>4, 'description'=>'Xe cá nhân sử dụng, bảo dưỡng định kỳ đầy đủ tại hãng Ford. Biển số Đà Nẵng, xe đẹp xuất sắc, không lỗi lầm. Camera 360, cảm biến lùi, ghế da bọc cao cấp.'],
            3  => (object)['id'=>3,  'title'=>'Mazda CX-5 Premium',       'price'=>'780 Triệu', 'status'=>'Mới 100%',        'brand'=>'Mazda',        'year'=>2024, 'km'=>0,      'fuel'=>'Xăng',     'transmission'=>'Tự động', 'color'=>'Đỏ Pha Lê',      'seats'=>5, 'seller'=>'Mazda Huế',    'phone'=>'0234 xxx xxx',  'location'=>'Huế',  'rating'=>5, 'description'=>'Xe mới 100% từ đại lý Mazda Huế. Phiên bản Premium 2.5L Skyactiv-G. Hỗ trợ vay ngân hàng lên đến 80%.'],
            4  => (object)['id'=>4,  'title'=>'Toyota Fortuner Legender', 'price'=>'1.2 Tỷ',   'status'=>'Đã qua sử dụng',  'brand'=>'Toyota',       'year'=>2021, 'km'=>52000, 'fuel'=>'Dầu',      'transmission'=>'Tự động', 'color'=>'Đen Metallic',    'seats'=>7, 'seller'=>'Chị Lan',     'phone'=>'0987 xxx xxx',  'location'=>'Hội An', 'rating'=>4, 'description'=>'Fortuner Legender máy dầu 2.8L. Xe đẹp, nội thất như mới, ghế da ventilated. Đầy đủ giấy tờ, sang tên ngay.'],
            5  => (object)['id'=>5,  'title'=>'Hyundai Tucson 2024',      'price'=>'820 Triệu', 'status'=>'Mới 100%',        'brand'=>'Hyundai',      'year'=>2024, 'km'=>0,      'fuel'=>'Xăng',     'transmission'=>'Tự động', 'color'=>'Xanh Dương',     'seats'=>5, 'seller'=>'Hyundai TC Motor', 'phone'=>'0234 xxx xxx', 'location'=>'Huế',  'rating'=>5, 'description'=>'Hyundai Tucson 2024 All New. Thiết kế Sensuous Sportiness, công nghệ SmartSense an toàn tiên tiến.'],
            6  => (object)['id'=>6,  'title'=>'Kia Seltos Luxury',        'price'=>'680 Triệu', 'status'=>'Đã qua sử dụng',  'brand'=>'Kia',          'year'=>2022, 'km'=>28000, 'fuel'=>'Xăng',     'transmission'=>'Tự động', 'color'=>'Trắng',           'seats'=>5, 'seller'=>'Anh Tuấn',    'phone'=>'0912 xxx xxx',  'location'=>'Huế',  'rating'=>4, 'description'=>'Kia Seltos bản Luxury 1.4T-GDI. Xe gia đình đi giữ gìn, đẹp không tì vết. Có hỗ trợ vay vốn ngân hàng.'],
            7  => (object)['id'=>7,  'title'=>'VinFast VF8 Plus',         'price'=>'1.05 Tỷ',  'status'=>'Mới 100%',        'brand'=>'VinFast',      'year'=>2024, 'km'=>0,      'fuel'=>'Điện',     'transmission'=>'Tự động', 'color'=>'Trắng Ngọc',     'seats'=>5, 'seller'=>'VinFast Huế',  'phone'=>'1800 xxx xxx',  'location'=>'Huế',  'rating'=>5, 'description'=>'VinFast VF8 Plus full options. Pin 87.7 kWh, phạm vi 471km/sạc. Autopilot, màn hình 15.6 inch. Bảo hành pin 10 năm.'],
            8  => (object)['id'=>8,  'title'=>'Mitsubishi Xpander 2022',  'price'=>'560 Triệu', 'status'=>'Đã qua sử dụng',  'brand'=>'Mitsubishi',   'year'=>2022, 'km'=>41000, 'fuel'=>'Xăng',     'transmission'=>'Tự động', 'color'=>'Bạc',             'seats'=>7, 'seller'=>'Anh Minh',    'phone'=>'0938 xxx xxx',  'location'=>'Quảng Trị', 'rating'=>3, 'description'=>'Xpander 1.5 AT Cross 2022. Xe gia đình 7 chỗ rộng rãi, tiết kiệm nhiên liệu. Đã kiểm tra kỹ càng, đảm bảo chất lượng.'],
            9  => (object)['id'=>9,  'title'=>'Mercedes-Benz C200 2023',  'price'=>'1.8 Tỷ',   'status'=>'Mới 100%',        'brand'=>'Mercedes-Benz','year'=>2023, 'km'=>0,      'fuel'=>'Xăng',     'transmission'=>'Tự động', 'color'=>'Đen Obsidian',   'seats'=>5, 'seller'=>'MB Luxury Cars', 'phone'=>'0234 xxx xxx', 'location'=>'Huế',  'rating'=>5, 'description'=>'Mercedes-Benz C200 Avantgarde 2023. Động cơ 2.0L Turbo 204hp. MBUX infotainment, ghế massage, hệ thống âm thanh Burmester.'],
            10 => (object)['id'=>10, 'title'=>'BMW 320i Sport Line',      'price'=>'1.5 Tỷ',   'status'=>'Đã qua sử dụng',  'brand'=>'BMW',          'year'=>2022, 'km'=>18000, 'fuel'=>'Xăng',     'transmission'=>'Tự động', 'color'=>'Xanh Phonic',    'seats'=>5, 'seller'=>'BMW Premium', 'phone'=>'0905 xxx xxx',   'location'=>'Đà Nẵng', 'rating'=>5, 'description'=>'BMW 320i Sport Line 2022. Động cơ TwinPower Turbo 184hp. Chạy ít, bảo dưỡng tại BMW. Biển số Đà Nẵng, đầy đủ option cao cấp.'],
        ]);

        $car = $allCars->get($id, (object)[
            'id'           => $id,
            'title'        => 'Xe mã số #' . $id,
            'price'        => 'Liên hệ',
            'status'       => 'Đã qua sử dụng',
            'brand'        => 'Khác',
            'year'         => '—',
            'km'           => '—',
            'fuel'         => '—',
            'transmission' => '—',
            'color'        => '—',
            'seats'        => '—',
            'seller'       => 'Ẩn danh',
            'phone'        => '—',
            'location'     => '—',
            'rating'       => 3,
            'description'  => 'Thông tin chi tiết đang được cập nhật.',
        ]);

        return view('products.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
