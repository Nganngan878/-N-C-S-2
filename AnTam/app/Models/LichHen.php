<?php

namespace App\Models;

use App\Enums\TrangThaiLichHen;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class LichHen extends Model
{
    protected $table = 'lich_hen';

    protected $fillable = [
        'ma_benh_nhan',
        'ma_bac_si',
        'ma_khung_gio',
        'ngay_kham',
        'gio_kham',
        'ly_do_kham',
        'trang_thai',
        'ghi_chu_nhan_vien',
    ];

    protected function casts(): array
    {
        return [
            'ngay_kham' => 'date',
            'trang_thai' => TrangThaiLichHen::class,
        ];
    }

    public function benhNhan(): BelongsTo
    {
        return $this->belongsTo(BenhNhan::class, 'ma_benh_nhan');
    }

    public function bacSi(): BelongsTo
    {
        return $this->belongsTo(BacSi::class, 'ma_bac_si');
    }

    public function khungGio(): BelongsTo
    {
        return $this->belongsTo(KhungGioKham::class, 'ma_khung_gio');
    }

    public function phieuDat(): HasOne
    {
        return $this->hasOne(PhieuDatLich::class, 'ma_lich_hen');
    }

    public function coTheHuy(): bool
    {
        return in_array($this->trang_thai, [
            TrangThaiLichHen::CHO_DUYET,
            TrangThaiLichHen::DA_DUYET,
        ], true)
            && $this->ma_khung_gio !== null
            && Carbon::parse($this->ngay_kham->toDateString().' '.$this->gio_kham)->isFuture();
    }
}
