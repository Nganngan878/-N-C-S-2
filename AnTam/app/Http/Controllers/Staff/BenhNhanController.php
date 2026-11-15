<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\UpdateBenhNhanRequest;
use App\Models\BenhNhan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class BenhNhanController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'tu_khoa' => ['nullable', 'string', 'max:100'],
        ]);

        $query = BenhNhan::query()
            ->with('taiKhoan')
            ->withCount('lichHen');

        if (filled($filters['tu_khoa'] ?? null)) {
            $keyword = $filters['tu_khoa'];
            $query->where(function (Builder $search) use ($keyword) {
                $search
                    ->where('ho_ten', 'like', '%'.$keyword.'%')
                    ->orWhere('so_dien_thoai', 'like', '%'.$keyword.'%')
                    ->orWhereHas('taiKhoan', function (Builder $account) use ($keyword) {
                        $account->where('email', 'like', '%'.$keyword.'%')
                            ->orWhere('ten_dang_nhap', 'like', '%'.$keyword.'%');
                    });
            });
        }

        $benhNhan = $query
            ->orderBy('ho_ten')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('nhan-vien.benh-nhan.index', compact('benhNhan'));
    }

    public function show(BenhNhan $benhNhan)
    {
        $benhNhan->load('taiKhoan')->loadCount('lichHen');
        $lichHen = $benhNhan->lichHen()
            ->with(['bacSi.chuyenKhoa', 'phieuDat'])
            ->orderByDesc('gio_kham')
            ->paginate(10, ['*'], 'lich_hen_page')
            ->withQueryString();

        return view('nhan-vien.benh-nhan.show', compact('benhNhan', 'lichHen'));
    }

    public function capNhat(UpdateBenhNhanRequest $request, BenhNhan $benhNhan)
    {
        $benhNhan->update($request->validated());

        return redirect()
            ->route('nhan-vien.benh-nhan.show', $benhNhan)
            ->with('thanh_cong', 'Đã cập nhật thông tin người bệnh.');
    }
}
