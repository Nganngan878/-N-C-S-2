<?php

namespace App\Http\Controllers;

use App\Models\BacSi;
use App\Models\ChuyenKhoa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TimBacSiController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'tu_khoa' => ['nullable', 'string', 'max:100'],
            'chuyen_khoa' => ['nullable', 'integer', 'exists:chuyen_khoa,id'],
        ]);

        $query = BacSi::query()
            ->with('chuyenKhoa')
            ->orderBy('ho_ten')
            ->orderBy('id');

        if (filled($filters['tu_khoa'] ?? null)) {
            $keyword = $filters['tu_khoa'];
            $query->where(function (Builder $query) use ($keyword) {
                $query->where('ho_ten', 'like', '%'.$keyword.'%')
                    ->orWhere('hoc_vi', 'like', '%'.$keyword.'%')
                    ->orWhereHas('chuyenKhoa', function (Builder $specialties) use ($keyword) {
                        $specialties->where('ten_chuyen_khoa', 'like', '%'.$keyword.'%');
                    });
            });
        }

        if (filled($filters['chuyen_khoa'] ?? null)) {
            $query->where('ma_chuyen_khoa', $filters['chuyen_khoa']);
        }

        $bacSi = $query->paginate(12)->withQueryString();
        $chuyenKhoa = ChuyenKhoa::query()->orderBy('ten_chuyen_khoa')->get();

        return view('bac-si.index', compact('bacSi', 'chuyenKhoa'));
    }

    public function show(BacSi $bacSi)
    {
        $bacSi->load('chuyenKhoa');

        return view('bac-si.show', compact('bacSi'));
    }
}
