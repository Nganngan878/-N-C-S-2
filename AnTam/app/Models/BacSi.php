<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BacSi extends Model
{
    protected $table = 'bac_si';

    protected $fillable = [
        'ho_ten',
        'ma_chuyen_khoa',
        'hoc_vi',
        'kinh_nghiem_nam',
        'gioi_thieu',
        'anh_dai_dien',
    ];

    protected function casts(): array
    {
        return [
            'kinh_nghiem_nam' => 'integer',
        ];
    }

    public function chuyenKhoa(): BelongsTo
    {
        return $this->belongsTo(ChuyenKhoa::class, 'ma_chuyen_khoa');
    }

    public function khungGioKham(): HasMany
    {
        return $this->hasMany(KhungGioKham::class, 'ma_bac_si');
    }

    public function lichHen(): HasMany
    {
        return $this->hasMany(LichHen::class, 'ma_bac_si');
    }
}
