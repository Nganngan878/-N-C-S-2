@extends('layouts.app')

@section('tieu_de', 'Chi tiết lịch hẹn — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('nhan-vien.dashboard') }}">Trang nhân viên</a>
        {!! icon('chevron') !!}
        <a href="{{ route('nhan-vien.lich-hen.index') }}">Quản lý lịch hẹn</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Chi tiết phiếu hẹn</span>
    </nav>

    <div class="page-heading">
        <h1>Chi tiết lịch hẹn</h1>
        <p>Xem thông tin đặt khám và cập nhật trạng thái xử lý.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            {!! icon('alert-circle') !!}
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <section class="panel appointment-detail">
        <div class="appointment-card-heading">
            <div class="booking-ticket-code">
                <span>Mã phiếu đặt lịch</span>
                <strong>{{ $lichHen->phieuDat?->ma_phieu ?? '—' }}</strong>
            </div>
            <span class="sample-pill">{{ $lichHen->trang_thai->label() }}</span>
        </div>

        <dl class="details-list">
            <div><dt>Người bệnh</dt><dd>{{ $lichHen->benhNhan->ho_ten }}</dd></div>
            <div><dt>Số điện thoại</dt><dd>{{ $lichHen->benhNhan->so_dien_thoai }}</dd></div>
            <div><dt>Email tài khoản</dt><dd>{{ $lichHen->benhNhan->taiKhoan?->email ?? '—' }}</dd></div>
            <div><dt>Bác sĩ</dt><dd>{{ $lichHen->bacSi->ho_ten }}</dd></div>
            <div><dt>Chuyên khoa</dt><dd>{{ $lichHen->bacSi->chuyenKhoa->ten_chuyen_khoa }}</dd></div>
            <div><dt>Ngày khám</dt><dd>{{ $lichHen->ngay_kham->format('d/m/Y') }}</dd></div>
            <div>
                <dt>Giờ khám</dt>
                <dd>{{ \Illuminate\Support\Carbon::parse($lichHen->gio_kham)->format('H:i') }}</dd>
            </div>
            <div><dt>Lý do khám</dt><dd>{{ $lichHen->ly_do_kham }}</dd></div>
            @if($lichHen->ghi_chu_nhan_vien)
                <div><dt>Ghi chú nhân viên</dt><dd>{{ $lichHen->ghi_chu_nhan_vien }}</dd></div>
            @endif
        </dl>
    </section>

    <section class="panel staff-appointment-actions">
        <div class="panel-heading">
            <h2>Thao tác xử lý</h2>
            <span class="muted small">{{ $lichHen->trang_thai->label() }}</span>
        </div>

        @if($trangThaiTiepTheo === [])
            <p class="panel-empty">Lịch hẹn đã ở trạng thái kết thúc và không thể cập nhật thêm.</p>
        @else
            <div class="staff-action-list">
                @foreach($trangThaiTiepTheo as $trangThaiMoi)
                    @php
                        $tuChoi = $trangThaiMoi === \App\Enums\TrangThaiLichHen::TU_CHOI;
                        $tenThaoTac = match ($trangThaiMoi) {
                            \App\Enums\TrangThaiLichHen::DA_DUYET => 'Duyệt lịch hẹn',
                            \App\Enums\TrangThaiLichHen::TU_CHOI => 'Từ chối lịch hẹn',
                            \App\Enums\TrangThaiLichHen::DA_DEN_KHAM => 'Đánh dấu đã đến khám',
                            \App\Enums\TrangThaiLichHen::HOAN_THANH => 'Hoàn tất lịch khám',
                            default => $trangThaiMoi->label(),
                        };
                    @endphp
                    <form
                        method="POST"
                        action="{{ route('nhan-vien.lich-hen.cap-nhat', $lichHen) }}"
                        class="staff-action-form"
                        @if($tuChoi) data-confirm="Xác nhận từ chối lịch hẹn này?" @endif
                    >
                        @csrf
                        <input type="hidden" name="trang_thai" value="{{ $trangThaiMoi->value }}">
                        <label for="ghi-chu-{{ $trangThaiMoi->value }}">
                            Ghi chú {{ $tuChoi ? '(bắt buộc khi từ chối)' : '(không bắt buộc)' }}
                            <textarea
                                id="ghi-chu-{{ $trangThaiMoi->value }}"
                                name="ghi_chu_nhan_vien"
                                rows="3"
                                maxlength="500"
                                @required($tuChoi)
                                placeholder="{{ $tuChoi ? 'Nhập lý do từ chối...' : 'Nhập ghi chú nếu cần...' }}"
                            >{{ old('ghi_chu_nhan_vien') }}</textarea>
                        </label>
                        <button type="submit" @class(['button', 'button-danger' => $tuChoi])>
                            {{ $tenThaoTac }}
                        </button>
                    </form>
                @endforeach
            </div>
        @endif

        <div class="form-actions">
            <a class="button button-outline" href="{{ route('nhan-vien.lich-hen.index') }}">Về danh sách lịch hẹn</a>
        </div>
    </section>
</div>
@endsection
