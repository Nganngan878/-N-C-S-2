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

class StaffAppointmentManagementTest extends TestCase
{
    public function test_staff_can_search_filter_and_view_appointments(): void
    {
        $staff = $this->createAccount('staff', VaiTro::NHAN_VIEN);
        $pending = $this->createAppointment('pending', TrangThaiLichHen::CHO_DUYET);
        $otherPending = $this->createAppointment('other-pending', TrangThaiLichHen::CHO_DUYET);
        $approved = $this->createAppointment('approved', TrangThaiLichHen::DA_DUYET);

        $this->actingAs($staff)
            ->get(route('nhan-vien.lich-hen.index', [
                'tu_khoa' => 'Bệnh nhân pending',
                'ngay' => $pending->ngay_kham->toDateString(),
                'trang_thai' => TrangThaiLichHen::CHO_DUYET->value,
                'ma_bac_si' => $pending->ma_bac_si,
                'ma_chuyen_khoa' => $pending->bacSi->ma_chuyen_khoa,
            ]))
            ->assertOk()
            ->assertSee($pending->phieuDat->ma_phieu)
            ->assertSee($pending->benhNhan->ho_ten)
            ->assertSee('Tất cả bác sĩ')
            ->assertSee('Tất cả chuyên khoa')
            ->assertDontSee($approved->phieuDat->ma_phieu);

        $this->get(route('nhan-vien.lich-hen.index', ['ma_bac_si' => $pending->ma_bac_si]))
            ->assertOk()
            ->assertSee($pending->phieuDat->ma_phieu)
            ->assertDontSee($otherPending->phieuDat->ma_phieu);

        $this->get(route('nhan-vien.lich-hen.index', [
            'ma_chuyen_khoa' => $pending->bacSi->ma_chuyen_khoa,
        ]))
            ->assertOk()
            ->assertSee($pending->phieuDat->ma_phieu)
            ->assertDontSee($otherPending->phieuDat->ma_phieu);

        $this->get(route('nhan-vien.lich-hen.show', $pending))
            ->assertOk()
            ->assertSee($pending->benhNhan->so_dien_thoai)
            ->assertSee($pending->bacSi->ho_ten)
            ->assertSee('Duyệt lịch hẹn')
            ->assertSee('Từ chối lịch hẹn');
    }

    public function test_staff_can_process_appointments_and_rejection_requires_a_reason(): void
    {
        $staff = $this->createAccount('processor', VaiTro::NHAN_VIEN);
        $appointment = $this->createAppointment('process', TrangThaiLichHen::CHO_DUYET);
        $rejection = $this->createAppointment('reject', TrangThaiLichHen::CHO_DUYET);
        $rejectedSlotId = $rejection->ma_khung_gio;

        $this->actingAs($staff)
            ->post(route('nhan-vien.lich-hen.cap-nhat', $appointment), [
                'trang_thai' => TrangThaiLichHen::DA_DUYET->value,
                'ghi_chu_nhan_vien' => 'Đã xác nhận với người bệnh.',
            ])
            ->assertRedirect(route('nhan-vien.lich-hen.show', $appointment))
            ->assertSessionHas('thanh_cong');

        $this->assertDatabaseHas('lich_hen', [
            'id' => $appointment->id,
            'trang_thai' => TrangThaiLichHen::DA_DUYET->value,
            'ghi_chu_nhan_vien' => 'Đã xác nhận với người bệnh.',
        ]);

        $this->post(route('nhan-vien.lich-hen.cap-nhat', $appointment), [
            'trang_thai' => TrangThaiLichHen::DA_DEN_KHAM->value,
        ])->assertRedirect(route('nhan-vien.lich-hen.show', $appointment));

        $this->assertDatabaseHas('lich_hen', [
            'id' => $appointment->id,
            'trang_thai' => TrangThaiLichHen::DA_DEN_KHAM->value,
            'ghi_chu_nhan_vien' => 'Đã xác nhận với người bệnh.',
        ]);

        $this->post(route('nhan-vien.lich-hen.cap-nhat', $appointment), [
            'trang_thai' => TrangThaiLichHen::HOAN_THANH->value,
        ])->assertRedirect(route('nhan-vien.lich-hen.show', $appointment));

        $this->assertDatabaseHas('lich_hen', [
            'id' => $appointment->id,
            'trang_thai' => TrangThaiLichHen::HOAN_THANH->value,
        ]);

        $this->post(route('nhan-vien.lich-hen.cap-nhat', $rejection), [
            'trang_thai' => TrangThaiLichHen::TU_CHOI->value,
            'ghi_chu_nhan_vien' => '',
        ])->assertSessionHasErrors('ghi_chu_nhan_vien');

        $this->post(route('nhan-vien.lich-hen.cap-nhat', $rejection), [
            'trang_thai' => TrangThaiLichHen::TU_CHOI->value,
            'ghi_chu_nhan_vien' => 'Bác sĩ không thể tiếp nhận vào thời gian này.',
        ])->assertRedirect(route('nhan-vien.lich-hen.show', $rejection));

        $this->assertDatabaseHas('lich_hen', [
            'id' => $rejection->id,
            'trang_thai' => TrangThaiLichHen::TU_CHOI->value,
            'ma_khung_gio' => null,
            'ghi_chu_nhan_vien' => 'Bác sĩ không thể tiếp nhận vào thời gian này.',
        ]);

        $nextPatient = $this->createPatient('rebook');
        $this->actingAs($nextPatient)
            ->post(route('dat-lich.store', $rejection->bacSi), [
                'ma_khung_gio' => $rejectedSlotId,
                'ly_do_kham' => 'Đặt lại khung giờ vừa được mở.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('lich_hen', [
            'ma_benh_nhan' => $nextPatient->benhNhan->id,
            'ma_khung_gio' => $rejectedSlotId,
            'trang_thai' => TrangThaiLichHen::CHO_DUYET->value,
        ]);
    }

    public function test_staff_cannot_skip_or_reopen_appointment_statuses(): void
    {
        $staff = $this->createAccount('guard', VaiTro::NHAN_VIEN);
        $pending = $this->createAppointment('skip', TrangThaiLichHen::CHO_DUYET);
        $cancelled = $this->createAppointment('cancelled', TrangThaiLichHen::DA_HUY);
        $completed = $this->createAppointment('completed', TrangThaiLichHen::HOAN_THANH);

        $this->actingAs($staff)
            ->post(route('nhan-vien.lich-hen.cap-nhat', $pending), [
                'trang_thai' => TrangThaiLichHen::HOAN_THANH->value,
            ])
            ->assertSessionHasErrors('trang_thai');

        $this->post(route('nhan-vien.lich-hen.cap-nhat', $cancelled), [
            'trang_thai' => TrangThaiLichHen::DA_DUYET->value,
        ])->assertSessionHasErrors('trang_thai');

        $this->post(route('nhan-vien.lich-hen.cap-nhat', $completed), [
            'trang_thai' => TrangThaiLichHen::DA_DUYET->value,
        ])->assertSessionHasErrors('trang_thai');

        $this->assertDatabaseHas('lich_hen', [
            'id' => $pending->id,
            'trang_thai' => TrangThaiLichHen::CHO_DUYET->value,
        ]);
        $this->assertDatabaseHas('lich_hen', [
            'id' => $cancelled->id,
            'trang_thai' => TrangThaiLichHen::DA_HUY->value,
        ]);
        $this->assertDatabaseHas('lich_hen', [
            'id' => $completed->id,
            'trang_thai' => TrangThaiLichHen::HOAN_THANH->value,
        ]);
    }

    public function test_only_staff_can_access_staff_appointment_routes(): void
    {
        $patient = $this->createAccount('patient', VaiTro::BENH_NHAN);
        $appointment = $this->createAppointment('private', TrangThaiLichHen::CHO_DUYET);

        $this->get(route('nhan-vien.lich-hen.index'))
            ->assertRedirect(route('nhan-vien.login'));

        $this->actingAs($patient)
            ->get(route('nhan-vien.lich-hen.index'))
            ->assertForbidden();

        $this->post(route('nhan-vien.lich-hen.cap-nhat', $appointment), [
            'trang_thai' => TrangThaiLichHen::DA_DUYET->value,
        ])->assertForbidden();

        $this->assertDatabaseHas('lich_hen', [
            'id' => $appointment->id,
            'trang_thai' => TrangThaiLichHen::CHO_DUYET->value,
        ]);
    }

    private function createAppointment(string $suffix, TrangThaiLichHen $status): LichHen
    {
        $account = $this->createPatient($suffix);
        $patient = $account->benhNhan;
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
            'ma_khung_gio' => $status === TrangThaiLichHen::DA_HUY ? null : $slot->id,
            'ngay_kham' => $slot->ngay_kham->toDateString(),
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

    private function createPatient(string $suffix): TaiKhoan
    {
        $account = $this->createAccount('patient_'.$suffix, VaiTro::BENH_NHAN);

        BenhNhan::create([
            'ma_tai_khoan' => $account->id,
            'ho_ten' => 'Bệnh nhân '.$suffix,
            'ngay_sinh' => '1990-01-01',
            'gioi_tinh' => 'Nam',
            'so_dien_thoai' => '0901234567',
            'dia_chi' => 'Quận 1',
        ]);

        return $account;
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
