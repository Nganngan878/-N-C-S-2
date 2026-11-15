<?php

namespace Database\Seeders;

use App\Models\BacSi;
use App\Models\ChuyenKhoa;
use Illuminate\Database\Seeder;

class BacSiSeeder extends Seeder
{
    public function run(): void
    {
        $danhSach = [
            ['ho_ten' => 'Nguyễn Văn An', 'chuyen_khoa' => 'Nội tổng quát', 'hoc_vi' => 'Bác sĩ Chuyên khoa II', 'kinh_nghiem_nam' => 15],
            ['ho_ten' => 'Trần Thị Mai', 'chuyen_khoa' => 'Nội tổng quát', 'hoc_vi' => 'Thạc sĩ Y khoa', 'kinh_nghiem_nam' => 8],
            ['ho_ten' => 'Lê Minh Châu', 'chuyen_khoa' => 'Nhi khoa', 'hoc_vi' => 'Bác sĩ Chuyên khoa I', 'kinh_nghiem_nam' => 10],
            ['ho_ten' => 'Phạm Quốc Bảo', 'chuyen_khoa' => 'Tim mạch', 'hoc_vi' => 'Tiến sĩ Y khoa', 'kinh_nghiem_nam' => 20],
            ['ho_ten' => 'Vũ Hoàng Yến', 'chuyen_khoa' => 'Da liễu', 'hoc_vi' => 'Thạc sĩ Y khoa', 'kinh_nghiem_nam' => 7],
            ['ho_ten' => 'Đặng Thu Hà', 'chuyen_khoa' => 'Tai - Mũi - Họng', 'hoc_vi' => 'Bác sĩ Chuyên khoa I', 'kinh_nghiem_nam' => 12],
            ['ho_ten' => 'Hoàng Đức Thịnh', 'chuyen_khoa' => 'Cơ xương khớp', 'hoc_vi' => 'Bác sĩ Chuyên khoa II', 'kinh_nghiem_nam' => 18],
        ];

        foreach ($danhSach as $item) {
            $chuyenKhoa = ChuyenKhoa::where('ten_chuyen_khoa', $item['chuyen_khoa'])->firstOrFail();

            BacSi::updateOrCreate(
                ['ho_ten' => $item['ho_ten']],
                [
                    'ma_chuyen_khoa' => $chuyenKhoa->id,
                    'hoc_vi' => $item['hoc_vi'],
                    'kinh_nghiem_nam' => $item['kinh_nghiem_nam'],
                    'gioi_thieu' => "Bác sĩ {$item['ho_ten']} có {$item['kinh_nghiem_nam']} năm kinh nghiệm trong lĩnh vực {$chuyenKhoa->ten_chuyen_khoa}.",
                ]
            );
        }
    }
}
