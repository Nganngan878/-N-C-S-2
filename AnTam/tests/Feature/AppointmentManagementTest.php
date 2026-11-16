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
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;

class AppointmentManagementTest extends TestCase
{
    public function test_patient_can_view_and_filter_only_their_own_appointments(): void
    {
        $patient = $this->createPatient('owner');
        $otherPatient = $this->createPatient('other');
        $pending = $this->createAppointment($patient, 'pending');
        $cancelled = $this->createAppointment($patient, 'cancelled', TrangThaiLichHen::DA_HUY);
        $pastApproved = $this->createAppointment($patient, 'past-approved', TrangThaiLichHen::DA_DUYET, true);
        $futureApproved = $this->createAppointment($patient, 'future-approved', TrangThaiLichHen::DA_DUYET);
        $otherAppointment = $this->createAppointment($otherPatient, 'private');

        $this->actingAs($patient)
            ->get(route('lich-hen.index'))
            ->assertOk()
            ->assertSee($pending->phieuDat->ma_phieu)
            ->assertSee($cancelled->phieuDat->ma_phieu)
            ->assertDontSee($otherAppointment->phieuDat->ma_phieu);

        $this->get(route('lich-hen.index', ['trang_thai' => TrangThaiLichHen::DA_HUY->value]))
            ->assertOk()
            ->assertSee($cancelled->phieuDat->ma_phieu)
            ->assertDontSee($pending->phieuDat->ma_phieu);

        $this->get(route('lich-hen.index', ['ngay' => $pastApproved->ngay_kham->toDateString()]))
            ->assertOk()
            ->assertSee($pastApproved->phieuDat->ma_phieu)
            ->assertDontSee($pending->phieuDat->ma_phieu)
            ->assertDontSee($cancelled->phieuDat->ma_phieu)
            ->assertDontSee($futureApproved->phieuDat->ma_phieu);

        $this->get(route('lich-hen.index', [
            'ngay' => $pastApproved->ngay_kham->toDateString(),
            'trang_thai' => TrangThaiLichHen::DA_DUYET->value,
        ]))
            ->assertOk()
            ->assertSee($pastApproved->phieuDat->ma_phieu)
            ->assertDontSee($futureApproved->phieuDat->ma_phieu);

        $this->get(route('lich-hen.show', $pending))
            ->assertOk()
            ->assertSee($pending->phieuDat->ma_phieu)
            ->assertSee($pending->bacSi->ho_ten);

        $this->get(route('lich-hen.show', $otherAppointment))
            ->assertNotFound();
    }

    public function test_cancelling_a_future_appointment_releases_its_slot_for_rebooking(): void
    {
        $patient = $this->createPatient('canceller');
        $nextPatient = $this->createPatient('next');
        $appointment = $this->createAppointment($patient, 'rebook');
        $slotId = $appointment->ma_khung_gio;

        $this->actingAs($patient)
            ->get(route('lich-hen.show', $appointment))
            ->assertOk()
            ->assertSee('Hủy lịch hẹn');

        $this->post(route('lich-hen.huy', $appointment))
            ->assertRedirect(route('lich-hen.show', $appointment))
            ->assertSessionHas('thanh_cong');

        $appointment->refresh();
        $this->assertSame(TrangThaiLichHen::DA_HUY, $appointment->trang_thai);
        $this->assertNull($appointment->ma_khung_gio);
        $this->assertDatabaseHas('lich_hen', [
            'id' => $appointment->id,
            'trang_thai' => TrangThaiLichHen::DA_HUY->value,
            'ma_khung_gio' => null,
        ]);

        $this->get(route('dat-lich.create', $appointment->bacSi))
            ->assertOk()
            ->assertSee('09:00 - 09:30');

        $this->actingAs($nextPatient)->post(route('dat-lich.store', $appointment->bacSi), [
            'ma_khung_gio' => $slotId,
            'ly_do_kham' => 'Tái khám sau khi đổi lịch',
        ])->assertRedirect();

        $this->assertDatabaseCount('lich_hen', 2);
        $this->assertDatabaseHas('lich_hen', [
            'ma_benh_nhan' => $nextPatient->benhNhan->id,
            'ma_khung_gio' => $slotId,
            'trang_thai' => TrangThaiLichHen::CHO_DUYET->value,
        ]);
    }

    public function test_slot_remains_unique_after_cancellation_migration(): void
    {
        $patient = $this->createPatient('unique-owner');
        $otherPatient = $this->createPatient('unique-other');
        $appointment = $this->createAppointment($patient, 'unique-slot');

        $this->expectException(QueryException::class);

        LichHen::create([
            'ma_benh_nhan' => $otherPatient->benhNhan->id,
            'ma_bac_si' => $appointment->ma_bac_si,
            'ma_khung_gio' => $appointment->ma_khung_gio,
            'ngay_kham' => $appointment->ngay_kham->toDateString(),
            'gio_kham' => $appointment->gio_kham,
            'ly_do_kham' => 'Thử đặt trùng khung giờ',
            'trang_thai' => TrangThaiLichHen::CHO_DUYET,
        ]);
    }

    public function test_patient_cannot_cancel_another_patients_or_ineligible_appointments(): void
    {
        $owner = $this->createPatient('owner');
        $otherPatient = $this->createPatient('intruder');
        $appointment = $this->createAppointment($owner, 'owned');
        $completed = $this->createAppointment($owner, 'completed', TrangThaiLichHen::HOAN_THANH);
        $past = $this->createAppointment($owner, 'past', TrangThaiLichHen::CHO_DUYET, true);

        $this->actingAs($otherPatient)
            ->post(route('lich-hen.huy', $appointment))
            ->assertNotFound();

        $this->actingAs($owner)
            ->from(route('lich-hen.show', $completed))
            ->post(route('lich-hen.huy', $completed))
            ->assertRedirect(route('lich-hen.show', $completed))
            ->assertSessionHasErrors('lich_hen');

        $this->from(route('lich-hen.show', $past))
            ->post(route('lich-hen.huy', $past))
            ->assertRedirect(route('lich-hen.show', $past))
            ->assertSessionHasErrors('lich_hen');

        $this->assertDatabaseHas('lich_hen', [
            'id' => $appointment->id,
            'trang_thai' => TrangThaiLichHen::CHO_DUYET->value,
        ]);
        $this->assertDatabaseHas('lich_hen', [
            'id' => $completed->id,
            'trang_thai' => TrangThaiLichHen::HOAN_THANH->value,
        ]);
        $this->assertDatabaseHas('lich_hen', [
            'id' => $past->id,
            'trang_thai' => TrangThaiLichHen::CHO_DUYET->value,
        ]);
    }

    private function createPatient(string $suffix): TaiKhoan
    {
        $taiKhoan = TaiKhoan::create([
            'ten_dang_nhap' => 'benhnhan_'.$suffix,
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => $suffix.'@example.test',
            'vai_tro' => VaiTro::BENH_NHAN,
        ]);

        BenhNhan::create([
            'ma_tai_khoan' => $taiKhoan->id,
            'ho_ten' => 'Bệnh nhân '.$suffix,
            'ngay_sinh' => '1990-01-01',
            'gioi_tinh' => 'Nam',
            'so_dien_thoai' => '0901234567',
            'dia_chi' => 'Quận 1',
        ]);

        return $taiKhoan;
    }

    private function createAppointment(
        TaiKhoan $taiKhoan,
        string $suffix,
        TrangThaiLichHen $status = TrangThaiLichHen::CHO_DUYET,
        bool $past = false
    ): LichHen {
        $chuyenKhoa = ChuyenKhoa::create([
            'ten_chuyen_khoa' => 'Chuyên khoa '.$suffix,
            'mo_ta' => 'Chuyên khoa kiểm thử',
            'icon' => 'heart',
        ]);
        $bacSi = BacSi::create([
            'ho_ten' => 'Bác sĩ '.$suffix,
            'ma_chuyen_khoa' => $chuyenKhoa->id,
            'hoc_vi' => 'Bác sĩ Chuyên khoa I',
            'kinh_nghiem_nam' => 8,
            'gioi_thieu' => 'Bác sĩ kiểm thử lịch hẹn.',
        ]);
        $ngayKham = $past ? today()->subDay() : today()->addDay();
        $khungGio = KhungGioKham::create([
            'ma_bac_si' => $bacSi->id,
            'ngay_kham' => $ngayKham->toDateString(),
            'gio_bat_dau' => '09:00:00',
            'gio_ket_thuc' => '09:30:00',
            'trang_thai' => true,
        ]);

        $lichHen = LichHen::create([
            'ma_benh_nhan' => $taiKhoan->benhNhan->id,
            'ma_bac_si' => $bacSi->id,
            'ma_khung_gio' => $status === TrangThaiLichHen::DA_HUY ? null : $khungGio->id,
            'ngay_kham' => $ngayKham->toDateString(),
            'gio_kham' => $khungGio->gio_bat_dau,
            'ly_do_kham' => 'Lý do khám kiểm thử',
            'trang_thai' => $status,
        ]);
        PhieuDatLich::create([
            'ma_lich_hen' => $lichHen->id,
            'ma_phieu' => 'PDL'.str_pad((string) $lichHen->id, 6, '0', STR_PAD_LEFT),
            'ngay_dat' => now(),
        ]);

        return $lichHen->load(['bacSi.chuyenKhoa', 'phieuDat']);
    }
}
