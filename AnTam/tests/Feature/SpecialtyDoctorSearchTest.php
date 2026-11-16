<?php

namespace Tests\Feature;

use App\Models\BacSi;
use App\Models\ChuyenKhoa;

class SpecialtyDoctorSearchTest extends TestCase
{
    public function test_guest_can_search_specialties_and_filter_doctors(): void
    {
        $noi = ChuyenKhoa::create([
            'ten_chuyen_khoa' => 'Nội tổng quát',
            'mo_ta' => 'Khám nội khoa',
            'icon' => 'stethoscope',
        ]);
        $nhi = ChuyenKhoa::create([
            'ten_chuyen_khoa' => 'Nhi khoa',
            'mo_ta' => 'Chăm sóc trẻ em',
            'icon' => 'baby',
        ]);

        $noiDoctor = BacSi::create([
            'ho_ten' => 'Nguyen Van An',
            'ma_chuyen_khoa' => $noi->id,
            'hoc_vi' => 'Bac si chuyen khoa I',
            'kinh_nghiem_nam' => 12,
            'gioi_thieu' => 'Kinh nghiem kham noi khoa.',
        ]);
        BacSi::create([
            'ho_ten' => 'Tran Thi Mai',
            'ma_chuyen_khoa' => $nhi->id,
            'hoc_vi' => 'Bac si chuyen khoa I',
            'kinh_nghiem_nam' => 8,
        ]);

        $this->get(route('chuyen-khoa.index', ['tu_khoa' => 'Nội']))
            ->assertOk()
            ->assertSee('Nội tổng quát')
            ->assertDontSee('Nhi khoa');

        $this->get(route('bac-si.index', [
            'tu_khoa' => 'Nguyen',
            'chuyen_khoa' => $noi->id,
        ]))
            ->assertOk()
            ->assertSee('Nguyen Van An')
            ->assertDontSee('Tran Thi Mai')
            ->assertSee(route('bac-si.show', $noiDoctor));

        $this->get(route('bac-si.index', ['tu_khoa' => 'Nội']))
            ->assertOk()
            ->assertSee('Nguyen Van An')
            ->assertDontSee('Tran Thi Mai');
    }

    public function test_doctor_search_handles_no_matches_and_rejects_invalid_specialty(): void
    {
        $this->get(route('bac-si.index', ['tu_khoa' => 'khong-ton-tai']))
            ->assertOk()
            ->assertSee('Không tìm thấy bác sĩ phù hợp');

        $this->get(route('bac-si.index', ['chuyen_khoa' => '999999']))
            ->assertSessionHasErrors('chuyen_khoa');

        $this->get(route('chuyen-khoa.index', ['tu_khoa' => 'khong-ton-tai']))
            ->assertOk()
            ->assertSee('Không tìm thấy chuyên khoa');
    }

    public function test_doctor_pagination_keeps_the_selected_specialty(): void
    {
        $chuyenKhoa = ChuyenKhoa::create([
            'ten_chuyen_khoa' => 'Da liễu',
            'mo_ta' => 'Chăm sóc da',
            'icon' => 'skin',
        ]);

        foreach (range(1, 13) as $number) {
            BacSi::create([
                'ho_ten' => 'Bac si '.$number,
                'ma_chuyen_khoa' => $chuyenKhoa->id,
                'hoc_vi' => 'Bac si',
                'kinh_nghiem_nam' => 5,
            ]);
        }

        $this->get(route('bac-si.index', ['chuyen_khoa' => $chuyenKhoa->id]))
            ->assertOk()
            ->assertSee('13 bác sĩ')
            ->assertSee('chuyen_khoa='.$chuyenKhoa->id, false)
            ->assertSee('page=2', false);
    }

    public function test_doctor_profile_is_available_and_unknown_doctor_returns_not_found(): void
    {
        $chuyenKhoa = ChuyenKhoa::create([
            'ten_chuyen_khoa' => 'Tim mạch',
            'mo_ta' => 'Chăm sóc tim mạch',
            'icon' => 'heart',
        ]);
        $bacSi = BacSi::create([
            'ho_ten' => 'Pham Quoc Bao',
            'ma_chuyen_khoa' => $chuyenKhoa->id,
            'hoc_vi' => 'Thac si Y khoa',
            'kinh_nghiem_nam' => 10,
            'gioi_thieu' => 'Bac si chuyen khoa tim mach.',
        ]);

        $this->get(route('bac-si.show', $bacSi))
            ->assertOk()
            ->assertSee('Pham Quoc Bao')
            ->assertSee('Tim mạch')
            ->assertSee('Bac si chuyen khoa tim mach.')
            ->assertSee(route('bac-si.index', ['chuyen_khoa' => $chuyenKhoa->id]));

        $this->get('/bac-si/999999')->assertNotFound();
    }

    public function test_seeders_create_a_browsable_specialty_catalog(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('chuyen_khoa', 6);
        $this->assertDatabaseCount('bac_si', 7);

        $this->get(route('chuyen-khoa.index'))
            ->assertOk()
            ->assertSee('Nội tổng quát')
            ->assertSee('Tim mạch')
            ->assertSee('bác sĩ');

        $this->get(route('bac-si.index'))
            ->assertOk()
            ->assertSee('Nguyễn Văn An')
            ->assertSee('Lê Minh Châu');
    }

    public function test_homepage_search_submits_to_doctor_search(): void
    {
        $this->get(route('trang-chu'))
            ->assertOk()
            ->assertSee('action="'.route('bac-si.index').'"', false)
            ->assertSee('name="tu_khoa"', false);
    }
}
