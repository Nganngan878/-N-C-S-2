<?php

namespace App\Http\Controllers\Staff;

use App\Enums\TrangThaiLichHen;
use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\UpdateLichHenRequest;
use App\Models\LichHen;
use App\Services\LichHenService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LichHenController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'tu_khoa' => ['nullable', 'string', 'max:100'],
            'ngay' => ['nullable', 'date_format:Y-m-d'],
            'trang_thai' => ['nullable', Rule::enum(TrangThaiLichHen::class)],
        ]);

        $query = LichHen::query()
            ->with(['benhNhan.taiKhoan', 'bacSi.chuyenKhoa', 'phieuDat']);

        if (filled($filters['trang_thai'] ?? null)) {
            $query->where('trang_thai', $filters['trang_thai']);
        }

        if (filled($filters['ngay'] ?? null)) {
            $query->whereDate('ngay_kham', $filters['ngay']);
        }

        if (filled($filters['tu_khoa'] ?? null)) {
            $keyword = $filters['tu_khoa'];
            $query->where(function (Builder $search) use ($keyword) {
                $search
                    ->whereHas('benhNhan', function (Builder $patient) use ($keyword) {
                        $patient->where('ho_ten', 'like', '%'.$keyword.'%')
                            ->orWhere('so_dien_thoai', 'like', '%'.$keyword.'%');
                    })
                    ->orWhereHas('bacSi', fn (Builder $doctor) => $doctor->where('ho_ten', 'like', '%'.$keyword.'%'))
                    ->orWhereHas('phieuDat', fn (Builder $ticket) => $ticket->where('ma_phieu', 'like', '%'.$keyword.'%'));
            });
        }

        $lichHen = $query
            ->orderByRaw('CASE WHEN trang_thai = ? THEN 0 ELSE 1 END', [TrangThaiLichHen::CHO_DUYET->value])
            ->orderBy('ngay_kham')
            ->orderBy('gio_kham')
            ->paginate(15)
            ->withQueryString();
        $trangThai = TrangThaiLichHen::cases();

        return view('nhan-vien.lich-hen.index', compact('lichHen', 'trangThai'));
    }

    public function show(LichHen $lichHen)
    {
        $lichHen->load(['benhNhan.taiKhoan', 'bacSi.chuyenKhoa', 'phieuDat']);
        $trangThaiTiepTheo = $lichHen->trang_thai->cacTrangThaiCoTheChuyenDen();

        return view('nhan-vien.lich-hen.show', compact('lichHen', 'trangThaiTiepTheo'));
    }

    public function capNhat(
        UpdateLichHenRequest $request,
        LichHen $lichHen,
        LichHenService $lichHenService
    ) {
        $duLieu = $request->validated();

        $lichHenService->capNhatTrangThaiChoNhanVien(
            $lichHen,
            TrangThaiLichHen::from($duLieu['trang_thai']),
            $duLieu['ghi_chu_nhan_vien'] ?? null,
        );

        return redirect()
            ->route('nhan-vien.lich-hen.show', $lichHen)
            ->with('thanh_cong', 'Đã cập nhật trạng thái lịch hẹn.');
    }
}
