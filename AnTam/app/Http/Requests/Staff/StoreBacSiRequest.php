<?php

namespace App\Http\Requests\Staff;

use App\Enums\VaiTro;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreBacSiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->vai_tro === VaiTro::NHAN_VIEN;
    }

    public function rules(): array
    {
        return [
            'ho_ten' => ['required', 'string', 'min:2', 'max:100'],
            'ma_chuyen_khoa' => ['required', 'integer', 'exists:chuyen_khoa,id'],
            'hoc_vi' => ['required', 'string', 'max:50'],
            'kinh_nghiem_nam' => ['required', 'integer', 'min:0', 'max:50'],
            'gioi_thieu' => ['nullable', 'string', 'max:1000'],
            'anh_dai_dien' => ['nullable', 'url', 'max:255'],
            'khung_gio' => ['required', 'array', 'min:1'],
            'khung_gio.*.ngay_kham' => ['required', 'date', 'after_or_equal:today'],
            'khung_gio.*.gio_bat_dau' => ['required', 'date_format:H:i'],
            'khung_gio.*.gio_ket_thuc' => [
                'required',
                'date_format:H:i',
                'after:khung_gio.*.gio_bat_dau',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'ho_ten' => 'họ tên',
            'ma_chuyen_khoa' => 'chuyên khoa',
            'hoc_vi' => 'học vị',
            'kinh_nghiem_nam' => 'kinh nghiệm (năm)',
            'gioi_thieu' => 'giới thiệu',
            'anh_dai_dien' => 'ảnh đại diện',
            'khung_gio' => 'khung giờ khám',
            'khung_gio.*.ngay_kham' => 'ngày khám',
            'khung_gio.*.gio_bat_dau' => 'giờ bắt đầu',
            'khung_gio.*.gio_ket_thuc' => 'giờ kết thúc',
        ];
    }

    public function messages(): array
    {
        return [
            'khung_gio.required' => 'Vui lòng thêm ít nhất một khung giờ khám.',
            'khung_gio.min' => 'Vui lòng thêm ít nhất một khung giờ khám.',
            'khung_gio.*.ngay_kham.after_or_equal' => 'Ngày khám không được ở trong quá khứ.',
            'khung_gio.*.gio_ket_thuc.after' => 'Giờ kết thúc phải sau giờ bắt đầu.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $khungGio = $this->input('khung_gio', []);
            if (! is_array($khungGio)) {
                return;
            }

            $daGap = [];
            foreach ($khungGio as $index => $khung) {
                if (! is_array($khung) || empty($khung['ngay_kham']) || empty($khung['gio_bat_dau'])) {
                    continue;
                }

                $khoa = $khung['ngay_kham'].' '.$khung['gio_bat_dau'];
                if (isset($daGap[$khoa])) {
                    $validator->errors()->add(
                        "khung_gio.$index.gio_bat_dau",
                        'Ngày và giờ bắt đầu của khung khám không được trùng nhau.'
                    );

                    continue;
                }

                $daGap[$khoa] = true;
            }
        });
    }
}
