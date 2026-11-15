<?php

namespace App\Http\Controllers\Staff;

use App\Enums\TrangThaiLichHen;
use App\Http\Controllers\Controller;
use App\Models\LichHen;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $homNay = today();
        $batDauTuan = $homNay->copy()->startOfWeek(Carbon::MONDAY);
        $ketThucTuan = $batDauTuan->copy()->addDays(6);

        $soLuongTheoTrangThai = LichHen::query()
            ->select('trang_thai')
            ->selectRaw('COUNT(*) AS so_luong')
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai');

        $thongKeTrangThai = collect(TrangThaiLichHen::cases())
            ->map(function (TrangThaiLichHen $trangThai) use ($soLuongTheoTrangThai) {
                return [
                    'value' => $trangThai->value,
                    'label' => $trangThai->label(),
                    'so_luong' => (int) $soLuongTheoTrangThai->get($trangThai->value, 0),
                    'class' => match ($trangThai) {
                        TrangThaiLichHen::CHO_DUYET => 'orange-dot',
                        TrangThaiLichHen::DA_DUYET => 'blue-dot',
                        TrangThaiLichHen::DA_DEN_KHAM => 'teal-dot',
                        TrangThaiLichHen::HOAN_THANH => 'green-dot',
                        TrangThaiLichHen::TU_CHOI => 'red-dot',
                        TrangThaiLichHen::DA_HUY => 'gray-dot',
                    },
                ];
            });

        $tongLichHen = $thongKeTrangThai->sum('so_luong');
        $thongKe = [
            'tong_lich_hen' => $tongLichHen,
            'cho_duyet' => (int) $soLuongTheoTrangThai->get(TrangThaiLichHen::CHO_DUYET->value, 0),
            'da_duyet' => (int) $soLuongTheoTrangThai->get(TrangThaiLichHen::DA_DUYET->value, 0),
            'hom_nay' => LichHen::query()->whereDate('ngay_kham', $homNay)->count(),
        ];

        $soLuongTheoNgay = LichHen::query()
            ->select('ngay_kham')
            ->selectRaw('COUNT(*) AS so_luong')
            ->whereDate('ngay_kham', '>=', $batDauTuan->toDateString())
            ->whereDate('ngay_kham', '<=', $ketThucTuan->toDateString())
            ->groupBy('ngay_kham')
            ->get()
            ->mapWithKeys(fn (LichHen $lichHen) => [
                Carbon::parse($lichHen->ngay_kham)->toDateString() => (int) $lichHen->so_luong,
            ]);
        $soLichTrongNgayCaoNhat = max(1, (int) $soLuongTheoNgay->max());
        $tenThu = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
        $lichTrongTuan = collect(range(0, 6))
            ->map(function (int $ngayTrongTuan) use ($batDauTuan, $soLuongTheoNgay, $soLichTrongNgayCaoNhat, $tenThu) {
                $ngay = $batDauTuan->copy()->addDays($ngayTrongTuan);
                $soLuong = (int) $soLuongTheoNgay->get($ngay->toDateString(), 0);

                return [
                    'nhan' => $tenThu[$ngayTrongTuan],
                    'ngay' => $ngay->format('d/m'),
                    'so_luong' => $soLuong,
                    'phan_tram' => (int) round($soLuong / $soLichTrongNgayCaoNhat * 100),
                ];
            });

        $lichHenHomNay = LichHen::query()
            ->with(['benhNhan', 'bacSi.chuyenKhoa', 'phieuDat'])
            ->whereDate('ngay_kham', $homNay)
            ->orderBy('gio_kham')
            ->limit(10)
            ->get();

        $choDuyet = LichHen::query()
            ->with(['benhNhan', 'bacSi.chuyenKhoa', 'phieuDat'])
            ->where('trang_thai', TrangThaiLichHen::CHO_DUYET)
            ->orderBy('ngay_kham')
            ->orderBy('gio_kham')
            ->limit(8)
            ->get();

        return view('nhan-vien.dashboard', compact(
            'batDauTuan',
            'choDuyet',
            'ketThucTuan',
            'lichHenHomNay',
            'lichTrongTuan',
            'thongKe',
            'thongKeTrangThai',
        ));
    }
}
