@extends('layouts.app')

@section('tieu_de', 'Chi tiết lịch hẹn — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        {!! icon('chevron') !!}
        <a href="{{ route('lich-hen.index') }}">Lịch hẹn của tôi</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Chi tiết phiếu hẹn</span>
    </nav>

    <div class="page-heading">
        <h1>Chi tiết lịch hẹn</h1>
        <p>Kiểm tra thông tin phiếu và trạng thái xử lý của lịch khám.</p>
    </div>

    @error('lich_hen')
        <div class="alert alert-danger" role="alert">
            {!! icon('alert-circle') !!}
            <span>{{ $message }}</span>
        </div>
    @enderror

    <section class="panel appointment-detail">
        <div class="appointment-card-heading">
            <div class="booking-ticket-code">
                <span>Mã phiếu đặt lịch</span>
                <strong>{{ $lichHen->phieuDat?->ma_phieu ?? 'Chưa cấp' }}</strong>
            </div>
            <span class="sample-pill">{{ $lichHen->trang_thai->label() }}</span>
        </div>

        <dl class="details-list">
            <div><dt>Bác sĩ</dt><dd>{{ $lichHen->bacSi->ho_ten }}</dd></div>
            <div><dt>Chuyên khoa</dt><dd>{{ $lichHen->bacSi->chuyenKhoa->ten_chuyen_khoa }}</dd></div>
            <div><dt>Ngày khám</dt><dd>{{ $lichHen->ngay_kham->format('d/m/Y') }}</dd></div>
            <div>
                <dt>Giờ khám</dt>
                <dd>{{ \Illuminate\Support\Carbon::parse($lichHen->gio_kham)->format('H:i') }}</dd>
            </div>
            <div><dt>Trạng thái</dt><dd>{{ $lichHen->trang_thai->label() }}</dd></div>
            <div><dt>Lý do khám</dt><dd>{{ $lichHen->ly_do_kham }}</dd></div>
            @if($lichHen->ghi_chu_nhan_vien)
                <div><dt>Ghi chú từ nhân viên</dt><dd>{{ $lichHen->ghi_chu_nhan_vien }}</dd></div>
            @endif
        </dl>

        <div class="form-actions">
            <a class="button button-outline" href="{{ route('lich-hen.index') }}">Về danh sách lịch hẹn</a>
            @if($lichHen->coTheHuy())
                <form
                    method="POST"
                    action="{{ route('lich-hen.huy', $lichHen) }}"
                    data-confirm="Bạn có chắc muốn hủy lịch này không? Khung giờ sẽ được mở lại cho bệnh nhân khác."
                >
                    @csrf
                    <button type="submit" class="button button-danger">Hủy lịch hẹn</button>
                </form>
            @endif
        </div>

        @if(!$lichHen->coTheHuy() && !in_array($lichHen->trang_thai, [\App\Enums\TrangThaiLichHen::DA_HUY, \App\Enums\TrangThaiLichHen::TU_CHOI, \App\Enums\TrangThaiLichHen::HOAN_THANH], true))
            <p class="appointment-cancel-note">Chỉ có thể hủy lịch đang chờ hoặc đã duyệt trước giờ khám.</p>
        @endif
    </section>
</div>
@endsection
