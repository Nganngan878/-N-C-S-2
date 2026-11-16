<?php

namespace App\Http\Requests;

use App\Enums\VaiTro;
use Illuminate\Foundation\Http\FormRequest;

class DatLichRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->vai_tro === VaiTro::BENH_NHAN;
    }

    public function rules(): array
    {
        return [
            'ma_khung_gio' => ['required', 'integer', 'exists:khung_gio_kham,id'],
            'ly_do_kham' => ['required', 'string', 'min:10', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_khung_gio' => 'khung giờ khám',
            'ly_do_kham' => 'lý do khám',
        ];
    }

    public function messages(): array
    {
        return [
            'ma_khung_gio.exists' => 'Khung giờ không tồn tại.',
            'ly_do_kham.min' => 'Lý do khám phải có ít nhất 10 ký tự.',
        ];
    }
}
