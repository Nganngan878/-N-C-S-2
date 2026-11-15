@extends('layouts.app')

@section('tieu_de', 'Xác nhận đặt lịch — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        {!! icon('chevron') !!}
        <a href="{{ route('bac-si.index') }}">Tìm bác sĩ</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Xác nhận đặt lịch</span>
    </nav>

    <section class="booking-confirmation panel">
        <span class="booking-confirmation-icon">{!! icon('check') !!}</span>
        <span class="eyebrow">YÊU CẦU ĐẶT LỊCH ĐÃ ĐƯỢC GHI NHẬN</span>
        <h1>Đặt lịch thành công</h1>
        <p>Lịch hẹn đang chờ nhân viên xác nhận. Bạn hãy lưu lại mã phiếu để tiện tra cứu.</p>

        <div class="booking-ticket">
            <div class="booking-ticket-code">
                <span>Mã phiếu đặt lịch</span>
                <strong>{{ $lichHen->phieuDat->ma_phieu }}</strong>
            </div>
            <dl class="details-list">
                <div><dt>Bác sĩ</dt><dd>{{ $lichHen->bacSi->ho_ten }}</dd></div>
                <div><dt>Chuyên khoa</dt><dd>{{ $lichHen->bacSi->chuyenKhoa->ten_chuyen_khoa }}</dd></div>
                <div><dt>Ngày khám</dt><dd>{{ $lichHen->ngay_kham->format('d/m/Y') }}</dd></div>
                <div>
                    <dt>Giờ khám</dt>
                    <dd>{{ \Illuminate\Support\Carbon::parse($lichHen->gio_kham)->format('H:i') }}</dd>
                </div>
                <div><dt>Trạng thái</dt><dd><span class="sample-pill">{{ $lichHen->trang_thai->label() }}</span></dd></div>
                <div><dt>Lý do khám</dt><dd>{{ $lichHen->ly_do_kham }}</dd></div>
            </dl>
        </div>

        <div class="form-actions">
            <a class="button button-outline" href="{{ route('bac-si.show', $lichHen->bacSi) }}">Xem hồ sơ bác sĩ</a>
            <a class="button" href="{{ route('trang-chu') }}">Về trang chủ {!! icon('arrow') !!}</a>
        </div>
    </section>
</div>
@endsection
