<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ten_dang_nhap' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[a-z0-9_]+$/', 'unique:tai_khoan,ten_dang_nhap'],
            'mat_khau' => ['required', 'string', 'min:8', 'max:128', 'confirmed'],
            'email' => ['required', 'email', 'max:255', 'unique:tai_khoan,email'],
            'ho_ten' => ['required', 'string', 'min:2', 'max:100'],
            'so_dien_thoai' => ['required', 'regex:/^0[35789][0-9]{8}$/'],
            'ngay_sinh' => ['required', 'date', 'before:today'],
            'gioi_tinh' => ['required', 'in:Nam,Nữ,Khác'],
            'dia_chi' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ten_dang_nhap' => 'tên đăng nhập',
            'mat_khau' => 'mật khẩu',
            'email' => 'email',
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
            'ten_dang_nhap.regex' => 'Tên đăng nhập chỉ được chứa chữ thường, số và dấu gạch dưới.',
            'ten_dang_nhap.unique' => 'Tên đăng nhập đã tồn tại.',
            'email.unique' => 'Email đã được sử dụng.',
            'mat_khau.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'so_dien_thoai.regex' => 'Số điện thoại không hợp lệ.',
            'ngay_sinh.before' => 'Ngày sinh phải trước ngày hôm nay.',
        ];
    }
}
