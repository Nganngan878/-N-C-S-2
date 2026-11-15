<?php

namespace App\Http\Controllers;

use App\Http\Requests\DatLichRequest;
use App\Models\BacSi;
use App\Models\LichHen;
use App\Services\LichHenService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DatLichController extends Controller
{
    public function create(Request $request, BacSi $bacSi)
    {
        $benhNhan = $request->user()->benhNhan;
        abort_unless($benhNhan, 403, 'Tài khoản chưa có hồ sơ bệnh nhân.');

        $bacSi->load('chuyenKhoa');
        $khungGioTheoNgay = $bacSi->khungGioKham()
            ->where('trang_thai', true)
            ->whereDoesntHave('lichHen')
            ->where(function (Builder $query) {
                $query->whereDate('ngay_kham', '>', today()->toDateString())
                    ->orWhere(function (Builder $query) {
                        $query->whereDate('ngay_kham', today()->toDateString())
                            ->where('gio_bat_dau', '>', now()->format('H:i:s'));
                    });
            })
            ->orderBy('ngay_kham')
            ->orderBy('gio_bat_dau')
            ->get()
            ->groupBy(fn ($khungGio) => $khungGio->ngay_kham->toDateString());

        return view('dat-lich.create', compact('bacSi', 'benhNhan', 'khungGioTheoNgay'));
    }

    public function store(DatLichRequest $request, BacSi $bacSi, LichHenService $lichHenService)
    {
        $benhNhan = $request->user()->benhNhan;
        abort_unless($benhNhan, 403, 'Tài khoản chưa có hồ sơ bệnh nhân.');

        $lichHen = $lichHenService->datLich(
            $bacSi,
            $benhNhan,
            (int) $request->validated('ma_khung_gio'),
            $request->validated('ly_do_kham'),
        );

        return redirect()
            ->route('dat-lich.success', $lichHen)
            ->with('thanh_cong', 'Yêu cầu đặt lịch đã được ghi nhận.');
    }

    public function success(Request $request, LichHen $lichHen)
    {
        $benhNhan = $request->user()->benhNhan;
        abort_unless($benhNhan && (int) $lichHen->ma_benh_nhan === (int) $benhNhan->id, 404);

        $lichHen->load(['bacSi.chuyenKhoa', 'phieuDat']);
        abort_unless($lichHen->phieuDat, 404);

        return view('dat-lich.success', compact('lichHen'));
    }
}
