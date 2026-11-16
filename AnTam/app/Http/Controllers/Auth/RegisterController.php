<?php

namespace App\Http\Controllers\Auth;

use App\Enums\VaiTro;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\BenhNhan;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.dang-ky');
    }

    public function store(RegisterRequest $request)
    {
        $taiKhoan = DB::transaction(function () use ($request) {
            $taiKhoan = TaiKhoan::create([
                'ten_dang_nhap' => $request->ten_dang_nhap,
                'mat_khau' => Hash::make($request->mat_khau),
                'email' => $request->email,
                'vai_tro' => VaiTro::BENH_NHAN,
            ]);

            BenhNhan::create([
                'ma_tai_khoan' => $taiKhoan->id,
                'ho_ten' => $request->ho_ten,
                'ngay_sinh' => $request->ngay_sinh,
                'gioi_tinh' => $request->gioi_tinh,
                'so_dien_thoai' => $request->so_dien_thoai,
                'dia_chi' => $request->dia_chi,
            ]);

            return $taiKhoan;
        });

        Auth::login($taiKhoan);
        $request->session()->regenerate();

        return redirect()->intended(route('trang-chu'))
            ->with('thanh_cong', 'Đăng ký thành công. Chào mừng bạn đến với An Tâm!');
    }
}
