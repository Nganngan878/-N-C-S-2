@extends('layouts.app')

@section('tieu_de', 'Thông tin bác sĩ — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        {!! icon('chevron') !!}
        <a href="{{ route('bac-si.index') }}">Tìm bác sĩ</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Thông tin bác sĩ</span>
    </nav>
    <div class="page-heading">
        <h1>Thông tin bác sĩ</h1>
        <p>Tìm hiểu chuyên môn và kinh nghiệm trước khi lựa chọn.</p>
    </div>

    <article class="panel doctor-profile">
        <div class="profile-header">
            <span class="image-placeholder" role="img" aria-label="Ảnh bác sĩ chưa được cập nhật"></span>
            <div>
                <a class="eyebrow" href="{{ route('bac-si.index', ['chuyen_khoa' => $bacSi->chuyenKhoa->id]) }}">
                    {{ $bacSi->chuyenKhoa->ten_chuyen_khoa }}
                </a>
                <h2>{{ $bacSi->ho_ten }}</h2>
                <p class="icon-text">{!! icon('stethoscope') !!} {{ $bacSi->kinh_nghiem_nam }} năm kinh nghiệm</p>
                <p class="icon-text muted">{!! icon('location') !!} {{ $bacSi->hoc_vi }}</p>
            </div>
        </div>
        <div class="profile-content">
            <h3>Giới thiệu</h3>
            <p>{{ $bacSi->gioi_thieu ?: 'Thông tin giới thiệu của bác sĩ đang được cập nhật.' }}</p>

            <h3>Thông tin chuyên môn</h3>
            <dl class="details-list">
                <div><dt>Chuyên khoa</dt><dd>{{ $bacSi->chuyenKhoa->ten_chuyen_khoa }}</dd></div>
                <div><dt>Học vị</dt><dd>{{ $bacSi->hoc_vi }}</dd></div>
                <div><dt>Kinh nghiệm</dt><dd>{{ $bacSi->kinh_nghiem_nam }} năm</dd></div>
            </dl>
        </div>
        <div class="profile-booking-cta">
            <p>Chọn ngày và khung giờ phù hợp để gửi yêu cầu đặt lịch khám.</p>
            @guest
                <a class="button" href="{{ route('dat-lich.create', $bacSi) }}">Đăng nhập để đặt lịch {!! icon('arrow') !!}</a>
            @else
                @if(auth()->user()->vai_tro === \App\Enums\VaiTro::BENH_NHAN)
                    <a class="button" href="{{ route('dat-lich.create', $bacSi) }}">Đặt lịch khám {!! icon('arrow') !!}</a>
                @else
                    <span class="muted">Chức năng đặt lịch dành cho bệnh nhân.</span>
                @endif
            @endguest
        </div>
    </article>

    <div class="form-actions">
        <a class="button button-outline" href="{{ route('bac-si.index', ['chuyen_khoa' => $bacSi->chuyenKhoa->id]) }}">
            {!! icon('chevron-left') !!} Bác sĩ cùng chuyên khoa
        </a>
        <a class="text-link" href="{{ route('chuyen-khoa.index') }}">Tất cả chuyên khoa {!! icon('arrow') !!}</a>
    </div>
</div>
@endsection
