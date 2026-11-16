<?php

namespace App\Http\Controllers;

use App\Models\ChuyenKhoa;
use Illuminate\Http\Request;

class ChuyenKhoaController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'tu_khoa' => ['nullable', 'string', 'max:100'],
        ]);

        $chuyenKhoa = ChuyenKhoa::query()
            ->withCount('bacSi')
            ->when(filled($filters['tu_khoa'] ?? null), function ($query) use ($filters) {
                $query->where(function ($query) use ($filters) {
                    $keyword = '%'.$filters['tu_khoa'].'%';
                    $query->where('ten_chuyen_khoa', 'like', $keyword)
                        ->orWhere('mo_ta', 'like', $keyword);
                });
            })
            ->orderBy('ten_chuyen_khoa')
            ->paginate(12)
            ->withQueryString();

        return view('chuyen-khoa.index', compact('chuyenKhoa'));
    }
}
