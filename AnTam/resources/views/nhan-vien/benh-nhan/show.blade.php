@extends('layouts.app')

@section('tieu_de', 'Hồ sơ người bệnh — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('nhan-vien.dashboard') }}">Bảng điều khiển</a>
        {!! icon('chevron') !!}
        <a href="{{ route('nhan-vien.benh-nhan.index') }}">Người bệnh</a>
        {!! icon('chevron') !!}
        <span aria-current="page">{{ $benhNhan->ho_ten }}</span>
    </nav>

    <div class="page-heading">
        <h1>Hồ sơ người bệnh</h1>
        <p>{{ $benhNhan->ho_ten }} · {{ $benhNhan->so_dien_thoai }}</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            {!! icon('alert-circle') !!}
            <ul class="alert-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="panel booking-panel">
        <h2>Thông tin cá nhân</h2>
        <form method="POST" action="{{ route('nhan-vien.benh-nhan.cap-nhat', $benhNhan) }}">
            @csrf
            <div class="form-grid">
                <label for="ho-ten">Họ và tên
                    <input
                        id="ho-ten"
                        type="text"
                        name="ho_ten"
                        value="{{ old('ho_ten', $benhNhan->ho_ten) }}"
                        required
                        minlength="2"
                        maxlength="100"
                    >
                </label>
                <label for="so-dien-thoai">Số điện thoại
                    <input
                        id="so-dien-thoai"
                        type="tel"
                        name="so_dien_thoai"
                        value="{{ old('so_dien_thoai', $benhNhan->so_dien_thoai) }}"
                        required
                        maxlength="15"
                    >
                </label>
                <label for="ngay-sinh">Ngày sinh
                    <input
                        id="ngay-sinh"
                        type="date"
                        name="ngay_sinh"
                        value="{{ old('ngay_sinh', $benhNhan->ngay_sinh->format('Y-m-d')) }}"
                        max="{{ today()->subDay()->toDateString() }}"
                        required
                    >
                </label>
                <label for="gioi-tinh">Giới tính
                    <select id="gioi-tinh" name="gioi_tinh" required>
                        @foreach(['Nam', 'Nữ', 'Khác'] as $gioiTinh)
                            <option value="{{ $gioiTinh }}" @selected(old('gioi_tinh', $benhNhan->gioi_tinh) === $gioiTinh)>
                                {{ $gioiTinh }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label for="dia-chi" class="span-2">Địa chỉ
                    <input
                        id="dia-chi"
                        type="text"
                        name="dia_chi"
                        value="{{ old('dia_chi', $benhNhan->dia_chi) }}"
                        maxlength="255"
                        placeholder="Chưa cập nhật"
                    >
                </label>
            </div>

            <dl class="details-list patient-account-details">
                <div><dt>Tên đăng nhập</dt><dd>{{ $benhNhan->taiKhoan->ten_dang_nhap }}</dd></div>
                <div><dt>Email</dt><dd>{{ $benhNhan->taiKhoan->email }}</dd></div>
                <div><dt>Tổng số lịch hẹn</dt><dd>{{ $benhNhan->lich_hen_count }}</dd></div>
            </dl>

            <div class="form-actions">
                <a href="{{ route('nhan-vien.benh-nhan.index') }}" class="button button-outline">Về danh sách</a>
                <button type="submit" class="button">{!! icon('check') !!} Lưu thông tin</button>
            </div>
        </form>
    </section>

    <section class="panel table-panel patient-appointments">
        <div class="panel-heading">
            <h2>Lịch sử khám</h2>
            <span class="muted small">{{ $benhNhan->lich_hen_count }} lịch hẹn</span>
        </div>

        <div class="table-scroll">
            <table>
                <caption class="sr-only">Lịch sử khám của người bệnh</caption>
                <thead>
                    <tr>
                        <th scope="col">Mã phiếu</th>
                        <th scope="col">Ngày và giờ</th>
                        <th scope="col">Bác sĩ / Chuyên khoa</th>
                        <th scope="col">Lý do khám</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lichHen as $lh)
                        <tr>
                            <td>{{ $lh->phieuDat?->ma_phieu ?? '—' }}</td>
                            <td>
                                {{ $lh->ngay_kham->format('d/m/Y') }}<br>
                                <small>{{ \Illuminate\Support\Carbon::parse($lh->gio_kham)->format('H:i') }}</small>
                            </td>
                            <td>
                                {{ $lh->bacSi->ho_ten }}<br>
                                <small>{{ $lh->bacSi->chuyenKhoa->ten_chuyen_khoa }}</small>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($lh->ly_do_kham, 60) }}</td>
                            <td><span class="sample-pill">{{ $lh->trang_thai->label() }}</span></td>
                            <td><a href="{{ route('nhan-vien.lich-hen.show', $lh) }}" class="text-link">Xem lịch</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-table">
                                {!! icon('calendar') !!}
                                Người bệnh chưa có lịch hẹn.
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
