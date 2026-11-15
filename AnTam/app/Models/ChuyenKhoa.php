<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChuyenKhoa extends Model
{
    protected $table = 'chuyen_khoa';

    protected $fillable = [
        'ten_chuyen_khoa',
        'mo_ta',
        'icon',
    ];

    public function bacSi(): HasMany
    {
        return $this->hasMany(BacSi::class, 'ma_chuyen_khoa');
    }
}
