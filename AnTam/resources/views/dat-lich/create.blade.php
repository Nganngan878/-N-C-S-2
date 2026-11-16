@extends('layouts.app')

@section('tieu_de', 'Đặt lịch khám — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        {!! icon('chevron') !!}
        <a href="{{ route('bac-si.index') }}">Tìm bác sĩ</a>
        {!! icon('chevron') !!}
        <a href="{{ route('bac-si.show', $bacSi) }}">{{ $bacSi->ho_ten }}</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Đặt lịch</span>
    </nav>

    <div class="page-heading">
        <h1>Đặt lịch khám</h1>
        <p>Chọn khung giờ còn trống và cho bác sĩ biết lý do thăm khám.</p>
    </div>

    <ol class="booking-steps" aria-label="Các bước đặt lịch">
        <li><span>1</span> Chọn bác sĩ</li>
        <li aria-current="step"><span>2</span> Chọn lịch khám</li>
        <li><span>3</span> Xác nhận</li>
    </ol>

    <section class="booking-context panel" aria-label="Thông tin đặt lịch">
        <div class="mini-doctor">
            <span class="image-placeholder" role="img" aria-label="Ảnh bác sĩ chưa được cập nhật"></span>
            <div>
                <span class="eyebrow">{{ $bacSi->chuyenKhoa->ten_chuyen_khoa }}</span>
                <strong>{{ $bacSi->ho_ten }}</strong>
                <span>{{ $bacSi->hoc_vi }} · {{ $bacSi->kinh_nghiem_nam }} năm kinh nghiệm</span>
            </div>
        </div>
        <p class="booking-patient"><span>Bệnh nhân</span><strong>{{ $benhNhan->ho_ten }}</strong></p>
    </section>

    @if($khungGioTheoNgay->isEmpty())
        <section class="panel empty-state">
            {!! icon('calendar') !!}
            <h2>Chưa có khung giờ trống</h2>
            <p>Bác sĩ hiện chưa có lịch khám phù hợp. Bạn có thể quay lại sau hoặc chọn bác sĩ khác.</p>
            <a class="button button-outline" href="{{ route('bac-si.index') }}">Tìm bác sĩ khác</a>
        </section>
    @else
        <form method="POST" action="{{ route('dat-lich.store', $bacSi) }}" class="booking-panel panel" data-dat-lich-form>
            @csrf

            <h2>1. Chọn ngày và giờ khám</h2>
            <p class="muted">Mỗi khung giờ chỉ nhận một lịch hẹn. Lịch được kiểm tra lại khi bạn xác nhận.</p>

            <div class="booking-schedule">
                @foreach($khungGioTheoNgay as $ngay => $khungGioTrongNgay)
                    <fieldset class="slot-date-group">
                        <legend>{{ \Illuminate\Support\Carbon::parse($ngay)->format('d/m/Y') }}</legend>
                        <div class="slot-grid">
                            @foreach($khungGioTrongNgay as $khungGio)
                                @php
                                    $gioBatDau = \Illuminate\Support\Carbon::parse($khungGio->gio_bat_dau)->format('H:i');
                                    $gioKetThuc = \Illuminate\Support\Carbon::parse($khungGio->gio_ket_thuc)->format('H:i');
                                    $tomTatKhungGio = $khungGio->ngay_kham->format('d/m/Y').' · '.$gioBatDau.' - '.$gioKetThuc;
                                @endphp
                                <label class="slot-option">
                                    <input
                                        type="radio"
                                        name="ma_khung_gio"
                                        value="{{ $khungGio->id }}"
                                        data-slot-summary="{{ $tomTatKhungGio }}"
                                        @checked((string) old('ma_khung_gio') === (string) $khungGio->id)
                                        required
                                    >
                                    <span>
                                        <strong>{{ $gioBatDau }} - {{ $gioKetThuc }}</strong>
                                        <small>Còn trống</small>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>
            @error('ma_khung_gio')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror

            <label class="booking-reason">
                2. Lý do khám <span class="req">*</span>
                <textarea name="ly_do_kham" rows="4" minlength="10" maxlength="500" required placeholder="Mô tả ngắn gọn triệu chứng hoặc lý do bạn muốn thăm khám">{{ old('ly_do_kham') }}</textarea>
                @error('ly_do_kham')
                    <span class="field-error" role="alert">{{ $message }}</span>
                @enderror
            </label>

            <section class="booking-review" aria-labelledby="review-title">
                <h2 id="review-title">3. Kiểm tra thông tin trước khi xác nhận</h2>
                <dl>
                    <div><dt>Bác sĩ</dt><dd>{{ $bacSi->ho_ten }} · {{ $bacSi->chuyenKhoa->ten_chuyen_khoa }}</dd></div>
                    <div><dt>Bệnh nhân</dt><dd>{{ $benhNhan->ho_ten }}</dd></div>
                    <div><dt>Ngày, giờ</dt><dd data-booking-slot>Chọn khung giờ phía trên</dd></div>
                    <div><dt>Lý do khám</dt><dd data-booking-reason>Chưa nhập lý do khám</dd></div>
                </dl>
                <p>Yêu cầu sẽ ở trạng thái chờ duyệt sau khi gửi. Khung giờ được giữ khi đặt lịch thành công.</p>
            </section>

            <div class="form-actions">
                <a class="button button-outline" href="{{ route('bac-si.show', $bacSi) }}">Quay lại hồ sơ bác sĩ</a>
                <button type="submit" class="button">Xác nhận đặt lịch {!! icon('arrow') !!}</button>
            </div>
        </form>
    @endif
</div>
@endsection
