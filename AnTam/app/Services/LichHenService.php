<?php

namespace App\Services;

use App\Enums\TrangThaiLichHen;
use App\Models\BacSi;
use App\Models\BenhNhan;
use App\Models\KhungGioKham;
use App\Models\LichHen;
use App\Models\PhieuDatLich;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LichHenService
{
    public function datLich(BacSi $bacSi, BenhNhan $benhNhan, int $maKhungGio, string $lyDoKham): LichHen
    {
        try {
            return DB::transaction(function () use ($bacSi, $benhNhan, $maKhungGio, $lyDoKham) {
                $khungGio = KhungGioKham::query()
                    ->whereKey($maKhungGio)
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $khungGio
                    || (int) $khungGio->ma_bac_si !== (int) $bacSi->id
                    || ! $khungGio->trang_thai
                    || Carbon::parse($khungGio->ngay_kham->toDateString().' '.$khungGio->gio_bat_dau)->lessThanOrEqualTo(now())
                    || $khungGio->lichHen()->exists()
                ) {
                    throw ValidationException::withMessages([
                        'ma_khung_gio' => 'Khung giờ này không còn trống. Vui lòng chọn khung giờ khác.',
                    ]);
                }

                $lichHen = LichHen::create([
                    'ma_benh_nhan' => $benhNhan->id,
                    'ma_bac_si' => $bacSi->id,
                    'ma_khung_gio' => $khungGio->id,
                    'ngay_kham' => $khungGio->ngay_kham->toDateString(),
                    'gio_kham' => $khungGio->gio_bat_dau,
                    'ly_do_kham' => $lyDoKham,
                    'trang_thai' => TrangThaiLichHen::CHO_DUYET,
                ]);

                PhieuDatLich::create([
                    'ma_lich_hen' => $lichHen->id,
                    'ma_phieu' => 'PDL'.str_pad((string) $lichHen->id, 6, '0', STR_PAD_LEFT),
                    'ngay_dat' => now(),
                ]);

                return $lichHen->load(['bacSi.chuyenKhoa', 'khungGio', 'phieuDat']);
            });
        } catch (QueryException $exception) {
            $sqlState = $exception->errorInfo[0] ?? null;
            $message = strtolower($exception->getMessage());

            if (
                in_array($sqlState, ['23000', '23505'], true)
                && str_contains($message, 'ma_khung_gio')
            ) {
                throw ValidationException::withMessages([
                    'ma_khung_gio' => 'Khung giờ này vừa được người khác đặt. Vui lòng chọn khung giờ khác.',
                ]);
            }

            throw $exception;
        }
    }

    public function huyLich(LichHen $lichHen): LichHen
    {
        return DB::transaction(function () use ($lichHen) {
            $lichHen = LichHen::query()
                ->whereKey($lichHen->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lichHen->coTheHuy()) {
                throw ValidationException::withMessages([
                    'lich_hen' => 'Lịch hẹn này không thể hủy vì đã bắt đầu, kết thúc hoặc không còn chờ khám.',
                ]);
            }

            $lichHen->update([
                'trang_thai' => TrangThaiLichHen::DA_HUY,
                'ma_khung_gio' => null,
            ]);

            return $lichHen;
        });
    }

    public function capNhatTrangThaiChoNhanVien(
        LichHen $lichHen,
        TrangThaiLichHen $trangThaiMoi,
        ?string $ghiChuNhanVien = null
    ): LichHen {
        return DB::transaction(function () use ($lichHen, $trangThaiMoi, $ghiChuNhanVien) {
            $lichHen = LichHen::query()
                ->whereKey($lichHen->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($trangThaiMoi, $lichHen->trang_thai->cacTrangThaiCoTheChuyenDen(), true)) {
                throw ValidationException::withMessages([
                    'trang_thai' => 'Không thể chuyển lịch hẹn sang trạng thái này.',
                ]);
            }

            if ($trangThaiMoi === TrangThaiLichHen::TU_CHOI && blank($ghiChuNhanVien)) {
                throw ValidationException::withMessages([
                    'ghi_chu_nhan_vien' => 'Vui lòng ghi lý do từ chối lịch hẹn.',
                ]);
            }

            $lichHen->update([
                'trang_thai' => $trangThaiMoi,
                'ma_khung_gio' => $trangThaiMoi === TrangThaiLichHen::TU_CHOI
                    ? null
                    : $lichHen->ma_khung_gio,
                'ghi_chu_nhan_vien' => $ghiChuNhanVien ?? $lichHen->ghi_chu_nhan_vien,
            ]);

            return $lichHen->refresh();
        });
    }
}
