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
use Illuminate\Support\Facades\Hash;

class StaffPatientManagementTest extends TestCase
{
    public function test_staff_can_search_patients_by_profile_and_account_details(): void
    {
        $staff = $this->createAccount('staff', VaiTro::NHAN_VIEN);
        $patient = $this->createPatient('le-thi-lan', 'Lê Thị Lan', '0912345678');
        $otherPatient = $this->createPatient('tran-van-minh', 'Trần Văn Minh', '0987654321');
        $this->createAppointment($patient, 'lan-appointment');

        $this->actingAs($staff)
            ->get(route('nhan-vien.benh-nhan.index', ['tu_khoa' => $patient->taiKhoan->email]))
            ->assertOk()
            ->assertSee($patient->ho_ten)
            ->assertSee($patient->taiKhoan->email)
            ->assertDontSee($otherPatient->ho_ten)
            ->assertViewHas('benhNhan', fn ($patients) => $patients->total() === 1
                && $patients->first()->lich_hen_count === 1);
    }

    public function test_staff_can_view_patient_history_and_update_profile(): void
    {
        $staff = $this->createAccount('editor', VaiTro::NHAN_VIEN);
        $patient = $this->createPatient('editable', 'Nguyễn An', '0901234567');
        $appointment = $this->createAppointment($patient, 'editable-appointment');

        $this->actingAs($staff)
            ->get(route('nhan-vien.benh-nhan.show', $patient))
            ->assertOk()
            ->assertSee($patient->taiKhoan->email)
            ->assertSee($appointment->phieuDat->ma_phieu)
            ->assertSee($appointment->bacSi->ho_ten)
            ->assertSee($appointment->ly_do_kham)
            ->assertSee('Lưu thông tin');

        $this->post(route('nhan-vien.benh-nhan.cap-nhat', $patient), [
            'ho_ten' => 'Nguyễn An Mới',
            'so_dien_thoai' => '0934567890',
            'ngay_sinh' => '1992-04-12',
            'gioi_tinh' => 'Nữ',
            'dia_chi' => 'Quận 3, TP.HCM',
        ])
            ->assertRedirect(route('nhan-vien.benh-nhan.show', $patient))
            ->assertSessionHas('thanh_cong');

        $this->assertDatabaseHas('benh_nhan', [
            'id' => $patient->id,
            'ho_ten' => 'Nguyễn An Mới',
            'so_dien_thoai' => '0934567890',
            'gioi_tinh' => 'Nữ',
            'dia_chi' => 'Quận 3, TP.HCM',
        ]);
        $this->assertSame('1992-04-12', $patient->fresh()->ngay_sinh->toDateString());
        $this->assertDatabaseHas('tai_khoan', [
            'id' => $patient->ma_tai_khoan,
            'email' => $patient->taiKhoan->email,
        ]);
    }

    public function test_invalid_patient_profile_data_is_rejected_without_changes(): void
    {
        $staff = $this->createAccount('invalid-editor', VaiTro::NHAN_VIEN);
        $patient = $this->createPatient('unchanged', 'Bùi Minh Châu', '0901234567');

        $this->actingAs($staff)
            ->from(route('nhan-vien.benh-nhan.show', $patient))
            ->post(route('nhan-vien.benh-nhan.cap-nhat', $patient), [
                'ho_ten' => 'A',
                'so_dien_thoai' => '0|12345678',
                'ngay_sinh' => today()->toDateString(),
                'gioi_tinh' => 'Không rõ',
                'dia_chi' => str_repeat('x', 256),
            ])
            ->assertRedirect(route('nhan-vien.benh-nhan.show', $patient))
            ->assertSessionHasErrors([
                'ho_ten',
                'so_dien_thoai',
                'ngay_sinh',
                'gioi_tinh',
                'dia_chi',
            ]);

        $this->assertDatabaseHas('benh_nhan', [
            'id' => $patient->id,
            'ho_ten' => 'Bùi Minh Châu',
            'so_dien_thoai' => '0901234567',
        ]);
    }

    public function test_only_staff_can_access_and_update_patient_profiles(): void
    {
        $patientAccount = $this->createAccount('patient-account', VaiTro::BENH_NHAN);
        $patient = $this->createPatient('protected', 'Hồ sơ riêng', '0901234567');
        $data = [
            'ho_ten' => 'Không được phép sửa',
            'so_dien_thoai' => '0901234567',
            'ngay_sinh' => '1990-01-01',
            'gioi_tinh' => 'Nam',
            'dia_chi' => 'Quận 1',
        ];

        $this->get(route('nhan-vien.benh-nhan.index'))
            ->assertRedirect(route('nhan-vien.login'));

        $this->actingAs($patientAccount)
            ->get(route('nhan-vien.benh-nhan.show', $patient))
            ->assertForbidden();

        $this->post(route('nhan-vien.benh-nhan.cap-nhat', $patient), $data)
            ->assertForbidden();

        $this->assertDatabaseHas('benh_nhan', [
            'id' => $patient->id,
            'ho_ten' => 'Hồ sơ riêng',
        ]);
    }

    private function createPatient(string $suffix, string $name, string $phone): BenhNhan
    {
        $account = $this->createAccount($suffix, VaiTro::BENH_NHAN);

        return BenhNhan::create([
            'ma_tai_khoan' => $account->id,
            'ho_ten' => $name,
            'ngay_sinh' => '1990-01-01',
            'gioi_tinh' => 'Nam',
            'so_dien_thoai' => $phone,
            'dia_chi' => 'Quận 1',
        ]);
    }

    private function createAppointment(BenhNhan $patient, string $suffix): LichHen
    {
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
            'ngay_kham' => today()->addDay()->toDateString(),
            'gio_bat_dau' => '09:00:00',
            'gio_ket_thuc' => '09:30:00',
            'trang_thai' => true,
        ]);
        $appointment = LichHen::create([
            'ma_benh_nhan' => $patient->id,
            'ma_bac_si' => $doctor->id,
            'ma_khung_gio' => $slot->id,
            'ngay_kham' => $slot->ngay_kham->toDateString(),
            'gio_kham' => $slot->gio_bat_dau,
            'ly_do_kham' => 'Khám tổng quát theo lịch hẹn.',
            'trang_thai' => TrangThaiLichHen::CHO_DUYET,
        ]);
        PhieuDatLich::create([
            'ma_lich_hen' => $appointment->id,
            'ma_phieu' => 'PDL'.str_pad((string) $appointment->id, 6, '0', STR_PAD_LEFT),
            'ngay_dat' => now(),
        ]);

        return $appointment->load(['bacSi.chuyenKhoa', 'phieuDat']);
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
