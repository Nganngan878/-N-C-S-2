@extends('layouts.app')

@section('tieu_de', 'Quản lý lịch hẹn — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('nhan-vien.dashboard') }}">Trang nhân viên</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Quản lý lịch hẹn</span>
    </nav>

    <div class="page-heading">
        <h1>Quản lý lịch hẹn</h1>
        <p>Tra cứu thông tin, duyệt yêu cầu và theo dõi tiến độ khám.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            {!! icon('alert-circle') !!}
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="GET" action="{{ route('nhan-vien.lich-hen.index') }}" class="panel staff-filters">
        <label for="tu-khoa">Tìm người bệnh, bác sĩ hoặc mã phiếu
            <input
                id="tu-khoa"
                type="search"
                name="tu_khoa"
                value="{{ request('tu_khoa') }}"
                maxlength="100"
                placeholder="Tên, số điện thoại, mã phiếu..."
            >
        </label>
        <label for="ngay-kham">Ngày khám
            <input id="ngay-kham" type="date" name="ngay" value="{{ request('ngay') }}">
        </label>
        <label for="ma-bac-si">Bác sĩ
            <select id="ma-bac-si" name="ma_bac_si">
                <option value="">Tất cả bác sĩ</option>
                @foreach($bacSi as $bacSiItem)
                    <option value="{{ $bacSiItem->id }}" @selected((string) request('ma_bac_si') === (string) $bacSiItem->id)>
                        {{ $bacSiItem->ho_ten }}
                    </option>
                @endforeach
            </select>
        </label>
        <label for="ma-chuyen-khoa">Chuyên khoa
            <select id="ma-chuyen-khoa" name="ma_chuyen_khoa">
                <option value="">Tất cả chuyên khoa</option>
                @foreach($chuyenKhoa as $chuyenKhoaItem)
                    <option value="{{ $chuyenKhoaItem->id }}" @selected((string) request('ma_chuyen_khoa') === (string) $chuyenKhoaItem->id)>
                        {{ $chuyenKhoaItem->ten_chuyen_khoa }}
                    </option>
                @endforeach
            </select>
        </label>
        <label for="trang-thai">Trạng thái
            <select id="trang-thai" name="trang_thai">
                <option value="">Tất cả trạng thái</option>
                @foreach($trangThai as $trangThaiItem)
                    <option value="{{ $trangThaiItem->value }}" @selected(request('trang_thai') === $trangThaiItem->value)>
                        {{ $trangThaiItem->label() }}
                    </option>
                @endforeach
            </select>
        </label>
        <button class="button" type="submit">{!! icon('search') !!} Tra cứu</button>
        @if(request()->hasAny(['tu_khoa', 'ngay', 'ma_bac_si', 'ma_chuyen_khoa', 'trang_thai']))
            <a href="{{ route('nhan-vien.lich-hen.index') }}" class="button button-outline">Xóa lọc</a>
        @endif
    </form>

    <section class="panel table-panel">
        <div class="panel-heading">
            <h2>Danh sách lịch hẹn</h2>
            <span class="muted small">{{ $lichHen->total() }} lịch hẹn</span>
        </div>

        <div class="table-scroll">
            <table>
                <caption class="sr-only">Danh sách lịch hẹn của bệnh nhân</caption>
                <thead>
                    <tr>
                        <th scope="col">Mã phiếu</th>
                        <th scope="col">Người bệnh</th>
                        <th scope="col">Bác sĩ / Chuyên khoa</th>
                        <th scope="col">Ngày và giờ khám</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lichHen as $lh)
                        <tr>
                            <td>{{ $lh->phieuDat?->ma_phieu ?? '—' }}</td>
                            <td>
                                {{ $lh->benhNhan->ho_ten }}<br>
                                <small>{{ $lh->benhNhan->so_dien_thoai }}</small>
                            </td>
                            <td>
                                {{ $lh->bacSi->ho_ten }}<br>
                                <small>{{ $lh->bacSi->chuyenKhoa->ten_chuyen_khoa }}</small>
                            </td>
                            <td>
                                {{ $lh->ngay_kham->format('d/m/Y') }}
                                {{ \Illuminate\Support\Carbon::parse($lh->gio_kham)->format('H:i') }}
                            </td>
                            <td><span class="sample-pill">{{ $lh->trang_thai->label() }}</span></td>
                            <td>
                                <a href="{{ route('nhan-vien.lich-hen.show', $lh) }}" class="text-link">Xem và xử lý</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-table">
                                {!! icon('calendar') !!}
                                Không tìm thấy lịch hẹn phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($lichHen->hasPages())
            <div class="pagination-wrap" style="padding: 0 24px 22px">
                {{ $lichHen->links('pagination.custom') }}
            </div>
        @endif
    </section>
</div>
@endsection
