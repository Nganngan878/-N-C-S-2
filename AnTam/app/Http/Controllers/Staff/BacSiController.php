<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StoreBacSiRequest;
use App\Models\BacSi;
use App\Models\ChuyenKhoa;
use Illuminate\Support\Facades\DB;

class BacSiController extends Controller
{
    public function index()
    {
        $bacSi = BacSi::query()
            ->with('chuyenKhoa')
            ->withCount('lichHen')
            ->orderBy('ho_ten')
            ->paginate(15);

        return view('nhan-vien.bac-si.index', compact('bacSi'));
    }

    public function create()
    {
        $khungGioCu = old('khung_gio', [
            ['ngay_kham' => '', 'gio_bat_dau' => '', 'gio_ket_thuc' => ''],
        ]);
        $khungGioCu = is_array($khungGioCu)
            ? array_values(array_filter($khungGioCu, 'is_array'))
            : [];
        if ($khungGioCu === []) {
            $khungGioCu = [['ngay_kham' => '', 'gio_bat_dau' => '', 'gio_ket_thuc' => '']];
        }

        $chuyenKhoa = ChuyenKhoa::query()->orderBy('ten_chuyen_khoa')->get();

        return view('nhan-vien.bac-si.form', compact('chuyenKhoa', 'khungGioCu'));
    }

    public function store(StoreBacSiRequest $request)
    {
        $data = $request->validated();
        $khungGio = $data['khung_gio'];
        unset($data['khung_gio']);

        DB::transaction(function () use ($data, $khungGio) {
            $bacSi = BacSi::create($data);

            foreach ($khungGio as $khung) {
                $bacSi->khungGioKham()->create($khung + ['trang_thai' => true]);
            }
        });

        return redirect()
            ->route('nhan-vien.bac-si.index')
            ->with('thanh_cong', 'Đã thêm bác sĩ mới cùng khung giờ khám.');
    }

    public function destroy(BacSi $bacSi)
    {
        $daXoa = DB::transaction(function () use ($bacSi) {
            $bacSi = BacSi::query()
                ->whereKey($bacSi->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($bacSi->lichHen()->exists()) {
                return false;
            }

            $bacSi->delete();

            return true;
        });

        if (! $daXoa) {
            return redirect()
                ->route('nhan-vien.bac-si.index')
                ->with('loi', 'Không thể xóa bác sĩ đã có lịch hẹn để bảo toàn lịch sử khám.');
        }

        return redirect()
            ->route('nhan-vien.bac-si.index')
            ->with('thanh_cong', 'Đã xóa hồ sơ bác sĩ.');
    }
}
