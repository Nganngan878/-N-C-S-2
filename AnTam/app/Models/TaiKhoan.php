<?php

namespace App\Models;

use App\Enums\VaiTro;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class TaiKhoan extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tai_khoan';

    protected $fillable = [
        'ten_dang_nhap',
        'mat_khau',
        'email',
        'vai_tro',
    ];

    protected $hidden = [
        'mat_khau',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'vai_tro' => VaiTro::class,
        ];
    }

    public function getAuthPassword()
    {
        return $this->mat_khau;
    }

    public function benhNhan()
    {
        return $this->hasOne(BenhNhan::class, 'ma_tai_khoan');
    }

    public function nhanVien()
    {
        return $this->hasOne(NhanVien::class, 'ma_tai_khoan');
    }

    public function thongBao()
    {
        return $this->hasMany(ThongBao::class, 'ma_tai_khoan')->orderByDesc('created_at');
    }
}
