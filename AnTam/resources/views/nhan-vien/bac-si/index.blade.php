@extends('layouts.app')

@section('tieu_de', 'Quản lý bác sĩ — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('nhan-vien.dashboard') }}">Bảng điều khiển</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Quản lý bác sĩ</span>
    </nav>

    <div class="staff-page-heading">
        <div>
            <span class="eyebrow">HỒ SƠ CHUYÊN MÔN</span>
            <h1>Quản lý bác sĩ</h1>
            <p>Tra cứu hồ sơ, chuyên môn và khung giờ khám.</p>
        </div>
        <a class="button" href="{{ route('nhan-vien.bac-si.create') }}">+ Thêm bác sĩ</a>
    </div>

    <section class="panel table-panel">
        <div class="panel-heading">
            <h2>Danh sách bác sĩ</h2>
            <span class="sample-pill">{{ $bacSi->total() }} bác sĩ</span>
        </div>

        <div class="table-scroll">
            <table>
                <caption class="sr-only">Danh sách hồ sơ bác sĩ</caption>
                <thead>
                    <tr>
                        <th scope="col">Họ và tên</th>
                        <th scope="col">Chuyên khoa</th>
                        <th scope="col">Học vị</th>
                        <th scope="col">Kinh nghiệm</th>
                        <th scope="col">Lịch hẹn</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bacSi as $bs)
                        <tr>
                            <td>{{ $bs->ho_ten }}</td>
                            <td>{{ $bs->chuyenKhoa->ten_chuyen_khoa }}</td>
                            <td>{{ $bs->hoc_vi }}</td>
                            <td>{{ $bs->kinh_nghiem_nam }} năm</td>
                            <td>{{ $bs->lich_hen_count }}</td>
                            <td>
                                <a href="{{ route('bac-si.show', $bs) }}" class="text-link">Xem hồ sơ</a>
                                <form method="POST" action="{{ route('nhan-vien.bac-si.destroy', $bs) }}" style="display:inline; margin-left:14px" data-confirm="Bạn có chắc muốn xóa hồ sơ bác sĩ này?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-btn" style="color:var(--danger)">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-table">
                                {!! icon('stethoscope') !!}
                                Chưa có hồ sơ bác sĩ.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bacSi->hasPages())
            <div class="pagination-wrap" style="padding: 0 24px 22px">
                {{ $bacSi->links('pagination.custom') }}
            </div>
        @endif
    </section>
</div>
@endsection
