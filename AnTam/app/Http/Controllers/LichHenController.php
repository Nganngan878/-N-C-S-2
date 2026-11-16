<?php

namespace App\Http\Controllers;

use App\Enums\TrangThaiLichHen;
use App\Models\LichHen;
use App\Services\LichHenService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LichHenController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'ngay' => ['nullable', 'date_format:Y-m-d'],
            'trang_thai' => ['nullable', Rule::enum(TrangThaiLichHen::class)],
        ]);
        $benhNhan = $request->user()->benhNhan;
        abort_unless($benhNhan, 403, 'Tài khoản chưa có hồ sơ bệnh nhân.');

        $query = $benhNhan->lichHen()
            ->with(['bacSi.chuyenKhoa', 'phieuDat']);

        if (filled($filters['trang_thai'] ?? null)) {
            $query->where('trang_thai', $filters['trang_thai']);
        }

        if (filled($filters['ngay'] ?? null)) {
            $query->whereDate('ngay_kham', $filters['ngay']);
        }

        $lichHen = $query
            ->orderByDesc('ngay_kham')
            ->orderByDesc('gio_kham')
            ->paginate(10)
            ->withQueryString();

        return view('lich-hen.index', compact('lichHen'));
    }

    public function show(Request $request, LichHen $lichHen)
    {
        $benhNhan = $request->user()->benhNhan;
        abort_unless($benhNhan && (int) $lichHen->ma_benh_nhan === (int) $benhNhan->id, 404);

        $lichHen->load(['bacSi.chuyenKhoa', 'phieuDat']);

        return view('lich-hen.show', compact('lichHen'));
    }

    public function huy(Request $request, LichHen $lichHen, LichHenService $lichHenService)
    {
        $benhNhan = $request->user()->benhNhan;
        abort_unless($benhNhan && (int) $lichHen->ma_benh_nhan === (int) $benhNhan->id, 404);

        $lichHenService->huyLich($lichHen);

        return redirect()
            ->route('lich-hen.show', $lichHen)
            ->with('thanh_cong', 'Đã hủy lịch hẹn. Khung giờ đã được mở lại.');
    }
}
