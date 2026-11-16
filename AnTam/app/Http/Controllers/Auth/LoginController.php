<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.dang-nhap');
    }

    public function store(LoginRequest $request)
    {
        $key = 'login.' . $request->ip();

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

        RateLimiter::clear($key);
        $request->session()->regenerate();

        // Chuyển hướng theo vai trò.
        if ($request->user()->vai_tro->value === 'NHAN_VIEN') {
            return redirect()->intended(route('nhan-vien.dashboard'));
        }

        return redirect()->intended(route('trang-chu'));
    }

    public function destroy(Request $request)
    {
        $laNhanVien = $request->user()?->vai_tro->value === 'NHAN_VIEN';

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($laNhanVien ? 'nhan-vien.login' : 'trang-chu');
    }
}
