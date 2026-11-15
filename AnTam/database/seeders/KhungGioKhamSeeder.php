<?php

namespace Database\Seeders;

use App\Models\BacSi;
use App\Models\KhungGioKham;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class KhungGioKhamSeeder extends Seeder
{
    public function run(): void
    {
        $lichTrongNgay = [
            ['08:00', '08:30'],
            ['09:00', '09:30'],
            ['14:00', '14:30'],
        ];

        foreach (BacSi::query()->orderBy('id')->get() as $bacSi) {
            for ($ngay = 0; $ngay < 10; $ngay++) {
                $ngayKham = today()->addDays($ngay)->startOfDay();

                foreach ($lichTrongNgay as [$batDau, $ketThuc]) {
                    if (Carbon::parse($ngayKham->toDateString().' '.$batDau)->lessThanOrEqualTo(now())) {
                        continue;
                    }

                    KhungGioKham::updateOrCreate(
                        [
                            'ma_bac_si' => $bacSi->id,
                            'ngay_kham' => $ngayKham,
                            'gio_bat_dau' => $batDau,
                        ],
                        [
                            'gio_ket_thuc' => $ketThuc,
                            'trang_thai' => true,
                        ]
                    );
                }
            }
        }
    }
}
