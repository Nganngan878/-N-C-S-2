<?php

namespace App\Http\Requests\Staff;

use App\Enums\VaiTro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBenhNhanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->vai_tro === VaiTro::NHAN_VIEN;
    }

    public function rules(): array
    {
        return [
            'ho_ten' => ['required', 'string', 'min:2', 'max:100'],
            'so_dien_thoai' => ['required', 'regex:/^0[35789][0-9]{8}$/'],
            'ngay_sinh' => ['required', 'date', 'before:today'],
            'gioi_tinh' => ['required', Rule::in(['Nam', 'Nữ', 'Khác'])],
            'dia_chi' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ho_ten' => 'họ tên',
            'so_dien_thoai' => 'số điện thoại',
            'ngay_sinh' => 'ngày sinh',
            'gioi_tinh' => 'giới tính',
            'dia_chi' => 'địa chỉ',
        ];
    }

    public function messages(): array
    {
        return [
            'so_dien_thoai.regex' => 'Số điện thoại không hợp lệ.',
            'ngay_sinh.before' => 'Ngày sinh phải trước ngày hôm nay.',
        ];
    }
}
