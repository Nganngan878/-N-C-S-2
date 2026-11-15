<?php

namespace Tests\Feature;

use App\Enums\VaiTro;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\TestCase;

class LoginTest extends TestCase
{
    public function test_both_login_pages_render(): void
    {
        $this->get('/dang-nhap')->assertOk()->assertSee('Đăng nhập bệnh nhân');
        $this->get('/nhan-vien/dang-nhap')->assertOk()->assertSee('Đăng nhập nhân viên');
    }

    public function test_patient_can_log_in(): void
    {
        $account = TaiKhoan::create([
            'ten_dang_nhap' => 'benhnhan_test',
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => 'benhnhan@example.test',
            'vai_tro' => VaiTro::BENH_NHAN,
        ]);

        $this->post('/dang-nhap', [
            'ten_dang_nhap' => 'benhnhan_test',
            'mat_khau' => 'MatKhau@123',
        ])->assertRedirect(route('trang-chu'));

        $this->assertAuthenticatedAs($account);
    }

    public function test_staff_can_log_in_through_staff_portal(): void
    {
        $account = TaiKhoan::create([
            'ten_dang_nhap' => 'nhanvien_test',
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => 'nhanvien@example.test',
            'vai_tro' => VaiTro::NHAN_VIEN,
        ]);

        $this->post('/nhan-vien/dang-nhap', [
            'ten_dang_nhap' => 'nhanvien_test',
            'mat_khau' => 'MatKhau@123',
        ])->assertRedirect(route('nhan-vien.dashboard'));

        $this->assertAuthenticatedAs($account);
    }

    public function test_patient_cannot_use_staff_login_portal(): void
    {
        TaiKhoan::create([
            'ten_dang_nhap' => 'benhnhan_sai_cong',
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => 'wrong-portal@example.test',
            'vai_tro' => VaiTro::BENH_NHAN,
        ]);

        $this->post('/nhan-vien/dang-nhap', [
            'ten_dang_nhap' => 'benhnhan_sai_cong',
            'mat_khau' => 'MatKhau@123',
        ])->assertSessionHasErrors('ten_dang_nhap');

        $this->assertGuest();
    }
}
