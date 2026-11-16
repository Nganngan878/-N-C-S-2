<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhieuDatLich extends Model
{
    protected $table = 'phieu_dat_lich';

    protected $fillable = [
        'ma_lich_hen',
        'ma_phieu',
        'ngay_dat',
    ];

    protected function casts(): array
    {
        return [
            'ngay_dat' => 'datetime',
        ];
    }

    public function lichHen(): BelongsTo
    {
        return $this->belongsTo(LichHen::class, 'ma_lich_hen');
    }
}
