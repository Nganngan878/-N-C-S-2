<?php

namespace Tests\Feature;

use App\Enums\VaiTro;
use App\Models\BacSi;
use App\Models\BenhNhan;
use App\Models\ChuyenKhoa;
use App\Models\KhungGioKham;
use App\Models\LichHen;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Hash;

class AppointmentBookingTest extends TestCase
{
    public function test_guest_is_returned_to_booking_after_login(): void
    {
        $bacSi = $this->createDoctor();
        $taiKhoan = $this->createPatient('login');

        $this->get(route('dat-lich.create', $bacSi))
            ->assertRedirect(route('login'));

        $this->post('/dang-nhap', [
            'ten_dang_nhap' => $taiKhoan->ten_dang_nhap,
            'mat_khau' => 'MatKhau@123',
        ])->assertRedirect(route('dat-lich.create', $bacSi));

        $this->assertAuthenticatedAs($taiKhoan);
        $this->get(route('dat-lich.create', $bacSi))
            ->assertOk()
            ->assertSee($bacSi->ho_ten);
    }

    public function test_guest_is_returned_to_booking_after_registration(): void
    {
        $bacSi = $this->createDoctor();

        $this->get(route('dat-lich.create', $bacSi))
            ->assertRedirect(route('login'));
        $this->get(route('dang-ky'))->assertOk();

        $this->post(route('dang-ky'), [
            'ho_ten' => 'Nguyễn Văn Mới',
            'ngay_sinh' => '2000-05-12',
            'gioi_tinh' => 'Nam',
            'so_dien_thoai' => '0901234567',
            'dia_chi' => 'Quận 1',
            'email' => 'booking-register@example.test',
            'ten_dang_nhap' => 'booking_register',
            'mat_khau' => 'MatKhau@123',
            'mat_khau_confirmation' => 'MatKhau@123',
        ])->assertRedirect(route('dat-lich.create', $bacSi));

        $this->assertAuthenticated();
        $this->get(route('dat-lich.create', $bacSi))
            ->assertOk()
            ->assertSee('Nguyễn Văn Mới');
    }

    public function test_patient_can_book_a_slot_and_view_the_receipt(): void
    {
        $bacSi = $this->createDoctor();
        $khungGio = $this->createSlot($bacSi);
        $taiKhoan = $this->createPatient('book');

        $this->actingAs($taiKhoan)
            ->get(route('dat-lich.create', $bacSi))
            ->assertOk()
            ->assertSee('Chọn ngày và giờ khám')
            ->assertSee('09:00 - 09:30');

        $response = $this->actingAs($taiKhoan)->post(route('dat-lich.store', $bacSi), [
            'ma_khung_gio' => $khungGio->id,
            'ly_do_kham' => 'Đau đầu kéo dài',
        ]);

        $lichHen = LichHen::query()->with('phieuDat')->firstOrFail();

        $response->assertRedirect(route('dat-lich.success', $lichHen));
        $this->assertDatabaseHas('lich_hen', [
            'ma_benh_nhan' => $taiKhoan->benhNhan->id,
            'ma_bac_si' => $bacSi->id,
            'ma_khung_gio' => $khungGio->id,
            'trang_thai' => 'CHO_DUYET',
            'ly_do_kham' => 'Đau đầu kéo dài',
        ]);
        $this->assertDatabaseHas('phieu_dat_lich', [
            'ma_lich_hen' => $lichHen->id,
            'ma_phieu' => 'PDL000001',
        ]);
        $this->assertNotNull($lichHen->phieuDat->ngay_dat);

        $this->get(route('dat-lich.success', $lichHen))
            ->assertOk()
            ->assertSee('PDL000001')
            ->assertSee('Chờ duyệt')
            ->assertSee('Đau đầu kéo dài');

        $this->get(route('dat-lich.create', $bacSi))
            ->assertOk()
            ->assertSee('Chưa có khung giờ trống');
    }

    public function test_a_slot_cannot_be_booked_twice_or_for_a_different_doctor(): void
    {
        $bacSi = $this->createDoctor('Bác sĩ Một', 'Khoa Một');
        $bacSiKhac = $this->createDoctor('Bác sĩ Hai', 'Khoa Hai');
        $khungGio = $this->createSlot($bacSi);
        $khungGioCuaBacSiKhac = $this->createSlot($bacSiKhac);
        $benhNhanMot = $this->createPatient('first');
        $benhNhanHai = $this->createPatient('second');

        $this->actingAs($benhNhanMot)->post(route('dat-lich.store', $bacSi), [
            'ma_khung_gio' => $khungGio->id,
            'ly_do_kham' => 'Đau đầu kéo dài',
        ])->assertRedirect();

        $this->actingAs($benhNhanHai)->post(route('dat-lich.store', $bacSi), [
            'ma_khung_gio' => $khungGio->id,
            'ly_do_kham' => 'Đau đầu kéo dài',
        ])->assertSessionHasErrors('ma_khung_gio');

        $this->post(route('dat-lich.store', $bacSi), [
            'ma_khung_gio' => $khungGioCuaBacSiKhac->id,
            'ly_do_kham' => 'Đau đầu kéo dài',
        ])->assertSessionHasErrors('ma_khung_gio');

        $this->assertDatabaseCount('lich_hen', 1);
    }

    public function test_invalid_reason_and_unavailable_slots_are_rejected(): void
    {
        $bacSi = $this->createDoctor();
        $khungGio = $this->createSlot($bacSi);
        $taiKhoan = $this->createPatient('invalid');

        $this->actingAs($taiKhoan)->post(route('dat-lich.store', $bacSi), [
            'ma_khung_gio' => $khungGio->id,
            'ly_do_kham' => 'Đau đầu',
        ])->assertSessionHasErrors('ly_do_kham');

        $khungGio->update(['trang_thai' => false]);

        $this->post(route('dat-lich.store', $bacSi), [
            'ma_khung_gio' => $khungGio->id,
            'ly_do_kham' => 'Đau đầu kéo dài',
        ])->assertSessionHasErrors('ma_khung_gio');

        $khungGioQuaHan = $khungGio->fresh();
        $khungGioQuaHan->update([
            'ngay_kham' => today()->subDay()->toDateString(),
            'trang_thai' => true,
        ]);

        $this->get(route('dat-lich.create', $bacSi))
            ->assertOk()
            ->assertSee('Chưa có khung giờ trống');
        $this->post(route('dat-lich.store', $bacSi), [
            'ma_khung_gio' => $khungGioQuaHan->id,
            'ly_do_kham' => 'Đau đầu kéo dài',
        ])->assertSessionHasErrors('ma_khung_gio');

        $this->assertDatabaseCount('lich_hen', 0);
    }

    public function test_catalog_seeders_provide_future_slots_for_booking(): void
    {
        $this->seed();

        $this->assertGreaterThan(
            0,
            KhungGioKham::query()
                ->where('trang_thai', true)
                ->whereDate('ngay_kham', '>=', today()->toDateString())
                ->count()
        );
    }

    public function test_only_patients_with_a_profile_can_book_and_receipts_are_private(): void
    {
        $bacSi = $this->createDoctor();
        $khungGio = $this->createSlot($bacSi);
        $benhNhan = $this->createPatient('owner');
        $taiKhoanKhac = $this->createPatient('other');

        $this->actingAs($taiKhoanKhac)
            ->get(route('dat-lich.create', $bacSi))
            ->assertOk();
        $this->actingAs($benhNhan)
            ->post(route('dat-lich.store', $bacSi), [
                'ma_khung_gio' => $khungGio->id,
                'ly_do_kham' => 'Đau đầu kéo dài',
            ])->assertRedirect();

        $lichHen = LichHen::query()->firstOrFail();
        $this->actingAs($taiKhoanKhac)
            ->get(route('dat-lich.success', $lichHen))
            ->assertNotFound();

        $nhanVien = TaiKhoan::create([
            'ten_dang_nhap' => 'nhanvien_booking',
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => 'staff-booking@example.test',
            'vai_tro' => VaiTro::NHAN_VIEN,
        ]);
        $this->actingAs($nhanVien)
            ->get(route('dat-lich.create', $bacSi))
            ->assertForbidden();

        $taiKhoanChuaCoHoSo = TaiKhoan::create([
            'ten_dang_nhap' => 'benhnhan_thieu_hoso',
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => 'missing-profile@example.test',
            'vai_tro' => VaiTro::BENH_NHAN,
        ]);
        $this->actingAs($taiKhoanChuaCoHoSo)
            ->get(route('dat-lich.create', $bacSi))
            ->assertForbidden();

        $this->assertDatabaseHas('lich_hen', [
            'ma_benh_nhan' => $benhNhan->benhNhan->id,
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

    private function createDoctor(string $name = 'Bác sĩ thử nghiệm', string $specialtyName = 'Chuyên khoa thử nghiệm'): BacSi
    {
        $chuyenKhoa = ChuyenKhoa::create([
            'ten_chuyen_khoa' => $specialtyName,
            'mo_ta' => 'Chuyên khoa kiểm thử',
            'icon' => 'heart',
        ]);

        return BacSi::create([
            'ho_ten' => $name,
            'ma_chuyen_khoa' => $chuyenKhoa->id,
            'hoc_vi' => 'Bác sĩ Chuyên khoa I',
            'kinh_nghiem_nam' => 8,
            'gioi_thieu' => 'Bác sĩ kiểm thử đặt lịch.',
        ]);
    }

    private function createSlot(BacSi $bacSi): KhungGioKham
    {
        return KhungGioKham::create([
            'ma_bac_si' => $bacSi->id,
            'ngay_kham' => today()->addDay()->toDateString(),
            'gio_bat_dau' => '09:00:00',
            'gio_ket_thuc' => '09:30:00',
            'trang_thai' => true,
        ]);
    }
}
