<?php

namespace Tests\Feature;

use App\Enums\VaiTro;
use App\Models\TaiKhoan;
use Illuminate\Support\Facades\Hash;

class HomeNavigationTest extends TestCase
{
    public function test_guest_can_open_homepage_and_navigate_to_authentication(): void
    {
        $this->get(route('trang-chu'))
            ->assertOk()
            ->assertSee('Chủ động chăm sóc')
            ->assertSee('Khám bệnh thuận tiện hơn')
            ->assertSee(route('dang-ky'))
            ->assertSee(route('login'));
    }

    public function test_authenticated_user_sees_account_navigation_and_can_sign_out(): void
    {
        $account = TaiKhoan::create([
            'ten_dang_nhap' => 'benhnhan_home',
            'mat_khau' => Hash::make('MatKhau@123'),
            'email' => 'benhnhan-home@example.test',
            'vai_tro' => VaiTro::BENH_NHAN,
        ]);

        $this->actingAs($account)
            ->get(route('trang-chu'))
            ->assertOk()
            ->assertSee('Xin chào,')
            ->assertSee('benhnhan_home')
            ->assertSee('Tài khoản')
            ->assertSee(route('dang-xuat'));
    }
}
