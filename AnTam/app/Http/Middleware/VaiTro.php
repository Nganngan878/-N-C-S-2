<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VaiTro
{
    /**
     * Kiểm tra vai trò của người dùng.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $vaiTro): Response
    {
        if (!$request->user()) {
            return redirect()->route($vaiTro === 'NHAN_VIEN' ? 'nhan-vien.login' : 'login');
        }

        if ($request->user()->vai_tro->value !== $vaiTro) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}
