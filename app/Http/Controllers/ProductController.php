<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest; // Import Form Request mới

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
     * Nhận Request đã được kiểm tra nghiêm ngặt
     */
    public function store(StoreProductRequest $request)
    {
        // Nhờ Form Request, dữ liệu đến đây chắc chắn đã hợp lệ 100%
        $validatedData = $request->validated();
        
        // Đoạn này sau này học Buổi 5 sẽ dùng để lưu vào Database thật
        // Post::create($validatedData);

        return redirect()->route('products.index')
                         ->with('success', 'Đăng tin bán xe thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Giả sử trong kho của chúng ta hiện tại chỉ có 3 chiếc xe mang ID 1, 2, 3
        // Nếu gõ ID khác 1, 2, 3 (ví dụ gõ 99), hệ thống sẽ lập tức kích hoạt trang 404
        if (!in_array($id, [1, 2, 3])) {
            abort(404); // Kích hoạt lỗi Không tìm thấy
        }

        $car = (object)['id' => $id, 'title' => 'Chi tiết mẫu xe mã số ' . $id, 'price' => 'Đang cập nhật', 'description' => 'Xe nguyên bản, bảo dưỡng định kỳ đầy đủ tại hãng.'];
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
