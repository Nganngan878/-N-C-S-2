<?php

namespace Tests\Feature;

use App\Enums\TrangThaiLichHen;
use App\Enums\VaiTro;
use App\Models\BacSi;
use App\Models\BenhNhan;
use App\Models\ChuyenKhoa;
use App\Models\KhungGioKham;
use App\Models\LichHen;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Hash;

class StaffDoctorManagementTest extends TestCase
{
    public function test_staff_can_open_doctor_management_and_create_pages(): void
    {
        $staff = $this->createAccount('staff-doctor-pages', VaiTro::NHAN_VIEN);

        $this->actingAs($staff)
            ->get(route('nhan-vien.bac-si.index'))
            ->assertOk()
            ->assertSee('Quản lý bác sĩ');

        $this->get(route('nhan-vien.bac-si.create'))
            ->assertOk()
            ->assertSee('khung_gio[0][ngay_kham]', false)
            ->assertSee('add-slot', false);
    }

    public function test_staff_can_create_a_doctor_with_multiple_appointment_slots(): void
    {
        $staff = $this->createAccount('staff-doctor-create', VaiTro::NHAN_VIEN);
        $specialty = $this->createSpecialty();
        $date = today()->addDays(2)->toDateString();

        $this->actingAs($staff)
            ->post(route('nhan-vien.bac-si.store'), $this->doctorData($specialty->id) + [
                'khung_gio' => [
                    ['ngay_kham' => $date, 'gio_bat_dau' => '08:00', 'gio_ket_thuc' => '08:30'],
                    ['ngay_kham' => $date, 'gio_bat_dau' => '08:30', 'gio_ket_thuc' => '09:00'],
                ],
            ])
            ->assertRedirect(route('nhan-vien.bac-si.index'))
            ->assertSessionHas('thanh_cong');

        $doctor = BacSi::firstOrFail();
        $this->assertDatabaseCount('khung_gio_kham', 2);
        $this->assertSame(2, $doctor->khungGioKham()->count());
    }

    public function test_staff_must_add_at_least_one_slot_when_creating_a_doctor(): void
    {
        $staff = $this->createAccount('staff-doctor-no-slot', VaiTro::NHAN_VIEN);
        $specialty = $this->createSpecialty();

        $this->actingAs($staff)
            ->post(route('nhan-vien.bac-si.store'), $this->doctorData($specialty->id))
            ->assertSessionHasErrors('khung_gio');

        $this->assertDatabaseCount('bac_si', 0);
    }

    public function test_staff_cannot_create_duplicate_or_invalid_slots(): void
    {
        $staff = $this->createAccount('staff-doctor-duplicate', VaiTro::NHAN_VIEN);
        $specialty = $this->createSpecialty();
        $date = today()->addDays(2)->toDateString();

        $this->actingAs($staff)
            ->post(route('nhan-vien.bac-si.store'), $this->doctorData($specialty->id) + [
                'khung_gio' => [
                    ['ngay_kham' => $date, 'gio_bat_dau' => '08:00', 'gio_ket_thuc' => '08:30'],
                    ['ngay_kham' => $date, 'gio_bat_dau' => '08:00', 'gio_ket_thuc' => '08:45'],
                ],
            ])
            ->assertSessionHasErrors('khung_gio.1.gio_bat_dau');

        $this->post(route('nhan-vien.bac-si.store'), $this->doctorData($specialty->id) + [
            'khung_gio' => [
                ['ngay_kham' => $date, 'gio_bat_dau' => '09:00', 'gio_ket_thuc' => '08:30'],
            ],
        ])->assertSessionHasErrors('khung_gio.0.gio_ket_thuc');

        $this->assertDatabaseCount('bac_si', 0);
    }

    public function test_staff_can_delete_a_doctor_without_appointments(): void
    {
        $staff = $this->createAccount('staff-doctor-delete', VaiTro::NHAN_VIEN);
        $doctor = $this->createDoctor();
        $slot = KhungGioKham::create([
            'ma_bac_si' => $doctor->id,
            'ngay_kham' => today()->addDay()->toDateString(),
            'gio_bat_dau' => '09:00:00',
            'gio_ket_thuc' => '09:30:00',
            'trang_thai' => true,
        ]);

        $this->actingAs($staff)
            ->delete(route('nhan-vien.bac-si.destroy', $doctor))
            ->assertRedirect(route('nhan-vien.bac-si.index'))
            ->assertSessionHas('thanh_cong');

        $this->assertDatabaseMissing('bac_si', ['id' => $doctor->id]);
        $this->assertDatabaseMissing('khung_gio_kham', ['id' => $slot->id]);
    }

    public function test_staff_cannot_delete_a_doctor_with_appointment_history(): void
    {
        $staff = $this->createAccount('staff-doctor-protected', VaiTro::NHAN_VIEN);
        $doctor = $this->createDoctor();
        $patientAccount = $this->createAccount('patient-doctor-protected', VaiTro::BENH_NHAN);
        $patient = BenhNhan::create([
            'ma_tai_khoan' => $patientAccount->id,
            'ho_ten' => 'Người bệnh kiểm thử',
            'ngay_sinh' => '1990-01-01',
            'gioi_tinh' => 'Nữ',
            'so_dien_thoai' => '0901234567',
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
            'ly_do_kham' => 'Khám sức khỏe định kỳ.',
            'trang_thai' => TrangThaiLichHen::CHO_DUYET,
        ]);

        $this->actingAs($staff)
            ->delete(route('nhan-vien.bac-si.destroy', $doctor))
            ->assertRedirect(route('nhan-vien.bac-si.index'))
            ->assertSessionHas('loi');

        $this->assertDatabaseHas('bac_si', ['id' => $doctor->id]);
        $this->assertDatabaseHas('lich_hen', ['id' => $appointment->id]);
    }

    private function createAccount(string $username, VaiTro $role): TaiKhoan
    {
        return TaiKhoan::create([
            'ten_dang_nhap' => $username,
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => $username.'@example.test',
            'vai_tro' => $role,
        ]);
    }

    private function createSpecialty(): ChuyenKhoa
    {
        return ChuyenKhoa::create([
            'ten_chuyen_khoa' => 'Nội tổng quát',
            'mo_ta' => 'Khám nội khoa',
            'icon' => 'stethoscope',
        ]);
    }

    private function createDoctor(): BacSi
    {
        return BacSi::create($this->doctorData($this->createSpecialty()->id));
    }

    private function doctorData(int $specialtyId): array
    {
        return [
            'ho_ten' => 'Bác sĩ kiểm thử',
            'ma_chuyen_khoa' => $specialtyId,
            'hoc_vi' => 'Bác sĩ Chuyên khoa I',
            'kinh_nghiem_nam' => 8,
        ];
    }
}
