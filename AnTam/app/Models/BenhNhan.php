<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BenhNhan extends Model
{
    use HasFactory;

    protected $table = 'benh_nhan';

    protected $fillable = [
        'ma_tai_khoan',
        'ho_ten',
        'ngay_sinh',
        'gioi_tinh',
        'so_dien_thoai',
        'dia_chi',
    ];

    protected function casts(): array
    {
        return [
            'ngay_sinh' => 'date',
        ];
    }

    public function taiKhoan()
    {
        return $this->belongsTo(TaiKhoan::class, 'ma_tai_khoan');
    }

    public function hoSo()
    {
        return $this->hasMany(HoSoBenhNhan::class, 'ma_benh_nhan');
    }

    public function lichHen()
    {
        return $this->hasMany(LichHen::class, 'ma_benh_nhan')->orderByDesc('ngay_kham');
    }
}
