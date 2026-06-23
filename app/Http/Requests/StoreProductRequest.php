<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Bắt buộc chuyển thành true để không bị lỗi 403
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'min:5', 'max:255'],
            'status'      => ['required', 'string'],
            'description' => ['required', 'string', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Tên dòng xe không được để trống.',
            'title.min'            => 'Tên dòng xe phải có ít nhất :min ký tự.',
            'description.required' => 'Mô tả chi tiết không được để trống.',
            'description.min'      => 'Mô tả phải có ít nhất :min ký tự.',
        ];
    }
}
