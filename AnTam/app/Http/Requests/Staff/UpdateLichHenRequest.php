<?php

namespace App\Http\Requests\Staff;

use App\Enums\TrangThaiLichHen;
use App\Enums\VaiTro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLichHenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->vai_tro === VaiTro::NHAN_VIEN;
    }

    public function rules(): array
    {
        return [
            'trang_thai' => [
                'required',
                Rule::in([
                    TrangThaiLichHen::DA_DUYET->value,
                    TrangThaiLichHen::TU_CHOI->value,
                    TrangThaiLichHen::DA_DEN_KHAM->value,
                    TrangThaiLichHen::HOAN_THANH->value,
                ]),
            ],
            'ghi_chu_nhan_vien' => [
                'nullable',
                'string',
                'max:500',
                'required_if:trang_thai,'.TrangThaiLichHen::TU_CHOI->value,
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'trang_thai' => 'trạng thái lịch hẹn',
            'ghi_chu_nhan_vien' => 'ghi chú của nhân viên',
        ];
    }
}
