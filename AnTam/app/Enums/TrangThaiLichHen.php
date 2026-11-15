<?php

namespace App\Enums;

enum TrangThaiLichHen: string
{
    case CHO_DUYET = 'CHO_DUYET';
    case DA_DUYET = 'DA_DUYET';
    case DA_DEN_KHAM = 'DA_DEN_KHAM';
    case HOAN_THANH = 'HOAN_THANH';
    case TU_CHOI = 'TU_CHOI';
    case DA_HUY = 'DA_HUY';

    public function label(): string
    {
        return match ($this) {
            self::CHO_DUYET => 'Chờ duyệt',
            self::DA_DUYET => 'Đã duyệt',
            self::DA_DEN_KHAM => 'Đã đến khám',
            self::HOAN_THANH => 'Hoàn thành',
            self::TU_CHOI => 'Từ chối',
            self::DA_HUY => 'Đã hủy',
        };
    }

    public function cacTrangThaiCoTheChuyenDen(): array
    {
        return match ($this) {
            self::CHO_DUYET => [self::DA_DUYET, self::TU_CHOI],
            self::DA_DUYET => [self::DA_DEN_KHAM],
            self::DA_DEN_KHAM => [self::HOAN_THANH],
            default => [],
        };
    }
}
