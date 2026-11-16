<?php

namespace Database\Seeders;

use App\Models\ChuyenKhoa;
use Illuminate\Database\Seeder;

class ChuyenKhoaSeeder extends Seeder
{
    public function run(): void
    {
        $danhSach = [
            [
                'ten_chuyen_khoa' => 'Nội tổng quát',
                'mo_ta' => 'Khám và điều trị các bệnh nội khoa thường gặp, tầm soát sức khỏe định kỳ.',
                'icon' => 'stethoscope',
            ],
            [
                'ten_chuyen_khoa' => 'Nhi khoa',
                'mo_ta' => 'Chăm sóc sức khỏe trẻ em, tư vấn dinh dưỡng và theo dõi phát triển.',
                'icon' => 'baby',
            ],
            [
                'ten_chuyen_khoa' => 'Tim mạch',
                'mo_ta' => 'Khám và tư vấn các vấn đề về tim và hệ tuần hoàn.',
                'icon' => 'heart',
            ],
            [
                'ten_chuyen_khoa' => 'Da liễu',
                'mo_ta' => 'Khám và tư vấn các bệnh về da, tóc và móng.',
                'icon' => 'skin',
            ],
            [
                'ten_chuyen_khoa' => 'Tai - Mũi - Họng',
                'mo_ta' => 'Khám và điều trị các vấn đề về tai, mũi, họng và vùng đầu cổ.',
                'icon' => 'ear',
            ],
            [
                'ten_chuyen_khoa' => 'Cơ xương khớp',
                'mo_ta' => 'Khám và tư vấn các vấn đề về xương, khớp và cơ.',
                'icon' => 'bone',
            ],
        ];

        foreach ($danhSach as $item) {
            ChuyenKhoa::updateOrCreate(
                ['ten_chuyen_khoa' => $item['ten_chuyen_khoa']],
                $item
            );
        }
    }
}
