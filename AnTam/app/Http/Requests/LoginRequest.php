<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ten_dang_nhap' => ['required', 'string'],
            'mat_khau' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ten_dang_nhap' => 'tên đăng nhập',
            'mat_khau' => 'mật khẩu',
        ];
    }
}
