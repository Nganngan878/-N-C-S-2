<?php

namespace App\Http\Controllers\Staff;

use App\Enums\VaiTro;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.nhan-vien-dang-nhap');
    }

    public function store(LoginRequest $request)
    {
        $key = 'login-nhan-vien.' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withErrors([
                'ten_dang_nhap' => "Quá nhiều lần thử. Vui lòng thử lại sau {$seconds} giây.",
            ])->onlyInput('ten_dang_nhap');
        }

        $credentials = [
            'ten_dang_nhap' => $request->ten_dang_nhap,
            'password' => $request->mat_khau,
        ];

        if (!Auth::attempt($credentials, $request->boolean('ghi_nho'))) {
            RateLimiter::hit($key, 60);

            return back()->withErrors([
                'ten_dang_nhap' => 'Tên đăng nhập hoặc mật khẩu không đúng.',
            ])->onlyInput('ten_dang_nhap');
        }

        // Cổng này chỉ dành cho nhân viên y tế.
        if ($request->user()->vai_tro !== VaiTro::NHAN_VIEN) {
            RateLimiter::hit($key, 60);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'ten_dang_nhap' => 'Tài khoản này không có quyền truy cập khu vực nhân viên y tế.',
            ])->onlyInput('ten_dang_nhap');
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('nhan-vien.dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('nhan-vien.login');
    }
}
