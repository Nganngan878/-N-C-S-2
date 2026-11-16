<?php

namespace Tests\Feature;

use App\Enums\TrangThaiLichHen;
use App\Enums\VaiTro;
use App\Models\BacSi;
use App\Models\BenhNhan;
use App\Models\ChuyenKhoa;
use App\Models\KhungGioKham;
use App\Models\LichHen;
use App\Models\PhieuDatLich;
use App\Models\TaiKhoan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class StaffDashboardTest extends TestCase
{
    public function test_staff_dashboard_shows_complete_statistics_and_relevant_appointments(): void
    {
        $staff = $this->createAccount('staff', VaiTro::NHAN_VIEN);
        $homNay = today();
        $lichChoDuyetHomNay = $this->createAppointment('pending-today', TrangThaiLichHen::CHO_DUYET, $homNay);
        $lichDaDuyetHomNay = $this->createAppointment('approved-today', TrangThaiLichHen::DA_DUYET, $homNay);
        $lichDaDenKhamHomNay = $this->createAppointment('arrived-today', TrangThaiLichHen::DA_DEN_KHAM, $homNay);
        $lichHoanThanhHomNay = $this->createAppointment('complete-today', TrangThaiLichHen::HOAN_THANH, $homNay);
        $lichTuChoiHomNay = $this->createAppointment('rejected-today', TrangThaiLichHen::TU_CHOI, $homNay);
        $lichDaHuyHomNay = $this->createAppointment('cancelled-today', TrangThaiLichHen::DA_HUY, $homNay);
        $lichChoDuyetNgayMai = $this->createAppointment('pending-tomorrow', TrangThaiLichHen::CHO_DUYET, $homNay->copy()->addDay());

        $response = $this->actingAs($staff)->get(route('nhan-vien.dashboard'));

        $response->assertOk()
            ->assertSee('Bảng điều khiển')
            ->assertSee('Lịch hẹn trong tuần')
            ->assertSee('Lịch khám hôm nay')
            ->assertSee('Yêu cầu chờ duyệt')
            ->assertSee('Quản lý lịch hẹn')
            ->assertSee($lichChoDuyetHomNay->phieuDat->ma_phieu)
            ->assertSee($lichDaDuyetHomNay->phieuDat->ma_phieu)
            ->assertSee($lichDaDenKhamHomNay->phieuDat->ma_phieu)
            ->assertSee($lichHoanThanhHomNay->phieuDat->ma_phieu)
            ->assertSee($lichTuChoiHomNay->phieuDat->ma_phieu)
            ->assertSee($lichDaHuyHomNay->phieuDat->ma_phieu)
            ->assertSee($lichChoDuyetNgayMai->phieuDat->ma_phieu);

        $this->assertSame([
            'tong_lich_hen' => 7,
            'cho_duyet' => 2,
            'da_duyet' => 1,
            'hom_nay' => 6,
        ], $response->viewData('thongKe'));
        $this->assertCount(6, $response->viewData('lichHenHomNay'));
        $this->assertCount(2, $response->viewData('choDuyet'));
        $this->assertCount(7, $response->viewData('lichTrongTuan'));

        $weekStart = today()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6);
        $expectedWeekCount = collect([
            $lichChoDuyetHomNay,
            $lichDaDuyetHomNay,
            $lichDaDenKhamHomNay,
            $lichHoanThanhHomNay,
            $lichTuChoiHomNay,
            $lichDaHuyHomNay,
            $lichChoDuyetNgayMai,
        ])->filter(function (LichHen $lichHen) use ($weekStart, $weekEnd) {
            $date = $lichHen->ngay_kham->toDateString();

            return $date >= $weekStart->toDateString() && $date <= $weekEnd->toDateString();
        })->count();
        $this->assertSame($expectedWeekCount, $response->viewData('lichTrongTuan')->sum('so_luong'));

        $trangThaiDaHuy = $response->viewData('thongKeTrangThai')
            ->firstWhere('value', TrangThaiLichHen::DA_HUY->value);
        $this->assertSame(1, $trangThaiDaHuy['so_luong']);
        $trangThaiTuChoi = $response->viewData('thongKeTrangThai')
            ->firstWhere('value', TrangThaiLichHen::TU_CHOI->value);
        $this->assertSame(1, $trangThaiTuChoi['so_luong']);
    }

    public function test_dashboard_handles_an_empty_appointment_database(): void
    {
        $staff = $this->createAccount('empty-staff', VaiTro::NHAN_VIEN);

        $response = $this->actingAs($staff)->get(route('nhan-vien.dashboard'));

        $response->assertOk()
            ->assertSee('Hôm nay chưa có lịch hẹn.')
            ->assertSee('Không còn yêu cầu chờ duyệt.');

        $this->assertSame([
            'tong_lich_hen' => 0,
            'cho_duyet' => 0,
            'da_duyet' => 0,
            'hom_nay' => 0,
        ], $response->viewData('thongKe'));
        $this->assertSame(0, $response->viewData('lichTrongTuan')->sum('so_luong'));
    }

    public function test_dashboard_is_not_available_to_guests_or_patients(): void
    {
        $this->get(route('nhan-vien.dashboard'))
            ->assertRedirect(route('login'));

        $patient = $this->createAccount('patient', VaiTro::BENH_NHAN);
        $this->actingAs($patient)
            ->get(route('nhan-vien.dashboard'))
            ->assertForbidden();
    }

    private function createAppointment(
        string $suffix,
        TrangThaiLichHen $status,
        Carbon $date
    ): LichHen {
        $account = $this->createAccount('patient_'.$suffix, VaiTro::BENH_NHAN);
        $patient = BenhNhan::create([
            'ma_tai_khoan' => $account->id,
            'ho_ten' => 'Bệnh nhân '.$suffix,
            'ngay_sinh' => '1990-01-01',
            'gioi_tinh' => 'Nam',
            'so_dien_thoai' => '0901234567',
            'dia_chi' => 'Quận 1',
        ]);
        $specialty = ChuyenKhoa::create([
            'ten_chuyen_khoa' => 'Chuyên khoa '.$suffix,
            'mo_ta' => 'Chuyên khoa kiểm thử',
            'icon' => 'heart',
        ]);
        $doctor = BacSi::create([
            'ho_ten' => 'Bác sĩ '.$suffix,
            'ma_chuyen_khoa' => $specialty->id,
            'hoc_vi' => 'Bác sĩ Chuyên khoa I',
            'kinh_nghiem_nam' => 8,
            'gioi_thieu' => 'Bác sĩ kiểm thử lịch hẹn.',
        ]);
        $slot = KhungGioKham::create([
            'ma_bac_si' => $doctor->id,
            'ngay_kham' => $date->toDateString(),
            'gio_bat_dau' => '09:00:00',
            'gio_ket_thuc' => '09:30:00',
            'trang_thai' => true,
        ]);
        $appointment = LichHen::create([
            'ma_benh_nhan' => $patient->id,
            'ma_bac_si' => $doctor->id,
            'ma_khung_gio' => in_array($status, [TrangThaiLichHen::DA_HUY, TrangThaiLichHen::TU_CHOI], true)
                ? null
                : $slot->id,
            'ngay_kham' => $date->toDateString(),
            'gio_kham' => $slot->gio_bat_dau,
            'ly_do_kham' => 'Lý do khám kiểm thử',
            'trang_thai' => $status,
        ]);
        PhieuDatLich::create([
            'ma_lich_hen' => $appointment->id,
            'ma_phieu' => 'PDL'.str_pad((string) $appointment->id, 6, '0', STR_PAD_LEFT),
            'ngay_dat' => now(),
        ]);

        return $appointment->load(['benhNhan', 'bacSi.chuyenKhoa', 'phieuDat']);
    }

    private function createAccount(string $suffix, VaiTro $role): TaiKhoan
    {
        return TaiKhoan::create([
            'ten_dang_nhap' => 'tai_khoan_'.$suffix,
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => $suffix.'@example.test',
            'vai_tro' => $role,
        ]);
    }
}
