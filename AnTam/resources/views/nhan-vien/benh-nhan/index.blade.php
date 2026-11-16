@extends('layouts.app')

@section('tieu_de', 'Quản lý người bệnh — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('nhan-vien.dashboard') }}">Bảng điều khiển</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Người bệnh</span>
    </nav>

    <div class="page-heading">
        <h1>Quản lý người bệnh</h1>
        <p>Tra cứu thông tin liên hệ và lịch sử khám của người bệnh.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            {!! icon('alert-circle') !!}
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="GET" action="{{ route('nhan-vien.benh-nhan.index') }}" class="panel staff-filters">
        <label for="tu-khoa">Tìm người bệnh
            <input
                id="tu-khoa"
                type="search"
                name="tu_khoa"
                value="{{ request('tu_khoa') }}"
                maxlength="100"
                placeholder="Tên, số điện thoại, email hoặc tài khoản..."
            >
        </label>
        <button class="button" type="submit">{!! icon('search') !!} Tra cứu</button>
        @if(request()->filled('tu_khoa'))
            <a href="{{ route('nhan-vien.benh-nhan.index') }}" class="button button-outline">Xóa lọc</a>
        @endif
    </form>

    <section class="panel table-panel">
        <div class="panel-heading">
            <h2>Danh sách người bệnh</h2>
            <span class="muted small">{{ $benhNhan->total() }} hồ sơ</span>
        </div>

        <div class="table-scroll">
            <table>
                <caption class="sr-only">Danh sách người bệnh</caption>
                <thead>
                    <tr>
                        <th scope="col">Người bệnh</th>
                        <th scope="col">Điện thoại</th>
                        <th scope="col">Email tài khoản</th>
                        <th scope="col">Ngày sinh</th>
                        <th scope="col">Lịch hẹn</th>
                        <th scope="col">Hồ sơ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($benhNhan as $bn)
                        <tr>
                            <td>
                                {{ $bn->ho_ten }}<br>
                                <small>{{ $bn->taiKhoan->ten_dang_nhap }}</small>
                            </td>
                            <td>{{ $bn->so_dien_thoai }}</td>
                            <td>{{ $bn->taiKhoan->email }}</td>
                            <td>{{ $bn->ngay_sinh->format('d/m/Y') }}</td>
                            <td>{{ $bn->lich_hen_count }}</td>
                            <td><a href="{{ route('nhan-vien.benh-nhan.show', $bn) }}" class="text-link">Xem hồ sơ</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-table">
                                {!! icon('users') !!}
                                Không tìm thấy người bệnh phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($benhNhan->hasPages())
            <div class="pagination-wrap" style="padding: 0 24px 22px">
                {{ $benhNhan->links('pagination.custom') }}
            </div>
        @endif
    </section>
</div>
@endsection
