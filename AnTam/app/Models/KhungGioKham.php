<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KhungGioKham extends Model
{
    protected $table = 'khung_gio_kham';

    protected $fillable = [
        'ma_bac_si',
        'ngay_kham',
        'gio_bat_dau',
        'gio_ket_thuc',
        'trang_thai',
    ];

    protected function casts(): array
    {
        return [
            'ngay_kham' => 'date',
            'trang_thai' => 'boolean',
        ];
    }

    public function bacSi(): BelongsTo
    {
        return $this->belongsTo(BacSi::class, 'ma_bac_si');
    }

    public function lichHen(): HasOne
    {
        return $this->hasOne(LichHen::class, 'ma_khung_gio');
    }
}
