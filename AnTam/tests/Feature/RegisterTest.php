<?php

namespace Tests\Feature;

use App\Enums\VaiTro;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Hash;
use Tests\Feature\TestCase;

class RegisterTest extends TestCase
{
    public function test_guest_can_open_registration_page(): void
    {
        $this->get('/dang-ky')
            ->assertOk()
            ->assertSee('Tạo tài khoản');
    }

    public function test_patient_can_register_and_is_logged_in(): void
    {
        $this->post('/dang-ky', $this->validRegistrationData())
            ->assertRedirect(route('trang-chu'));

        $account = TaiKhoan::where('ten_dang_nhap', 'benhnhan_moi')->firstOrFail();

        $this->assertAuthenticatedAs($account);
        $this->assertSame(VaiTro::BENH_NHAN, $account->vai_tro);
        $this->assertTrue(Hash::check('MatKhau@123', $account->mat_khau));
        $this->get(route('trang-chu'))
            ->assertOk()
            ->assertSee('Xin chào,')
            ->assertSee('benhnhan_moi');
        $this->assertDatabaseHas('benh_nhan', [
            'ma_tai_khoan' => $account->id,
            'ho_ten' => 'Nguyễn Văn Test',
            'so_dien_thoai' => '0901234567',
        ]);
    }

    public function test_duplicate_username_is_rejected(): void
    {
        TaiKhoan::create([
            'ten_dang_nhap' => 'benhnhan_moi',
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => 'existing@example.test',
            'vai_tro' => VaiTro::BENH_NHAN,
        ]);

        $this->post('/dang-ky', $this->validRegistrationData())
            ->assertSessionHasErrors('ten_dang_nhap');

        $this->assertGuest();
    }

    public function test_invalid_phone_number_is_rejected(): void
    {
        $data = $this->validRegistrationData();
        $data['so_dien_thoai'] = '0|12345678';

        $this->post('/dang-ky', $data)
            ->assertSessionHasErrors('so_dien_thoai');

        $this->assertGuest();
    }

    private function validRegistrationData(): array
    {
        return [
            'ho_ten' => 'Nguyễn Văn Test',
            'ngay_sinh' => '2000-05-12',
            'gioi_tinh' => 'Nam',
            'so_dien_thoai' => '0901234567',
            'dia_chi' => 'Quận 1, TP.HCM',
            'email' => 'new-patient@example.test',
            'ten_dang_nhap' => 'benhnhan_moi',
            'mat_khau' => 'MatKhau@123',
            'mat_khau_confirmation' => 'MatKhau@123',
        ];
    }
}
