@extends('layouts.app')

@section('tieu_de', 'Trang chủ — An Tâm')
@section('main_class', '')

@section('noidung')
<section class="home-hero" aria-labelledby="home-title">
    <div class="container home-hero-inner">
        <div class="home-copy">
            <span class="eyebrow">AN TÂM · CHĂM SÓC SỨC KHỎE</span>
            @auth
                <h1 id="home-title">Xin chào,<br>{{ auth()->user()->ten_dang_nhap }}.</h1>
                <p>An Tâm đồng hành cùng bạn trong mỗi lần thăm khám. Từ đây, bạn có thể khám phá các tiện ích của hệ thống.</p>
                <div class="home-actions">
                    <a class="button button-outline" href="#tai-khoan">{!! icon('user') !!} Tài khoản của tôi</a>
                </div>
            @else
                <h1 id="home-title">Chủ động chăm sóc<br>sức khỏe, an tâm hơn.</h1>
                <p>Tìm hiểu cách An Tâm hỗ trợ bạn tra cứu thông tin, đặt lịch khám và theo dõi lịch hẹn.</p>
                <div class="home-actions">
                    <a class="button" href="{{ route('dang-ky') }}">Tạo tài khoản {!! icon('arrow') !!}</a>
                    <a class="button button-outline" href="{{ route('login') }}">Đăng nhập {!! icon('user') !!}</a>
                </div>
            @endauth
        </div>
        <div class="home-illustration" aria-hidden="true">
            {!! icon('hospital') !!}
            <span>An Tâm</span>
            <small>Chăm sóc sức khỏe tận tâm</small>
        </div>
    </div>
</section>

<div class="container banner-search-wrap">
    <form class="banner-search" method="GET" action="{{ route('bac-si.index') }}" aria-label="Tra cứu bác sĩ">
        <label for="home-search" class="sr-only">Tìm bác sĩ theo tên</label>
        <span class="search-symbol">{!! icon('search') !!}</span>
        <input id="home-search" name="tu_khoa" placeholder="Nhập tên bác sĩ hoặc chuyên khoa..." autocomplete="off">
        <button type="submit" class="button">Tìm kiếm {!! icon('arrow') !!}</button>
    </form>
</div>

<section class="section container home-features" id="tinh-nang" aria-labelledby="features-title">
    <div class="section-head">
        <div>
            <span class="eyebrow">ĐỒNG HÀNH CÙNG BẠN</span>
            <h2 id="features-title">Khám bệnh thuận tiện hơn</h2>
            <p>Các bước chính trong hành trình khám bệnh cùng An Tâm.</p>
        </div>
    </div>

    <div class="home-feature-grid">
        <article class="home-feature-card">
            <span class="home-feature-icon">{!! icon('search') !!}</span>
            <h3>Tra cứu thông tin</h3>
            <p>Tìm hiểu chuyên khoa và bác sĩ phù hợp với nhu cầu thăm khám.</p>
            <a class="text-link" href="{{ route('chuyen-khoa.index') }}">Xem chuyên khoa {!! icon('arrow') !!}</a>
        </article>
        <article class="home-feature-card">
            <span class="home-feature-icon">{!! icon('calendar') !!}</span>
            <h3>Đặt lịch khám</h3>
            <p>Chủ động chọn lịch hẹn để chuẩn bị tốt hơn cho lần thăm khám.</p>
            <a class="text-link" href="{{ route('bac-si.index') }}">Tìm bác sĩ để đặt lịch {!! icon('arrow') !!}</a>
        </article>
        <article class="home-feature-card">
            <span class="home-feature-icon">{!! icon('document') !!}</span>
            <h3>Theo dõi lịch hẹn</h3>
            <p>Xem lại thông tin và trạng thái các lịch khám của bạn.</p>
        </article>
    </div>
</section>

@auth
    <section class="container home-account" id="tai-khoan" aria-labelledby="account-title">
        <div>
            <span class="eyebrow">TÀI KHOẢN</span>
            <h2 id="account-title">Bạn đang đăng nhập với tên {{ auth()->user()->ten_dang_nhap }}</h2>
            <p class="muted">Kết thúc phiên làm việc trên thiết bị này khi bạn đã sử dụng xong.</p>
        </div>
        <form method="POST" action="{{ route('dang-xuat') }}">
            @csrf
            <button type="submit" class="button button-outline">{!! icon('logout') !!} Đăng xuất</button>
        </form>
    </section>
@else
    <section class="container home-cta">
        <div>
            <span class="eyebrow">BẮT ĐẦU CÙNG AN TÂM</span>
            <h2>Tạo tài khoản để bắt đầu</h2>
            <p>Đăng ký hoặc đăng nhập để sử dụng các tiện ích chăm sóc sức khỏe.</p>
        </div>
        <a class="button" href="{{ route('dang-ky') }}">Đăng ký ngay {!! icon('arrow') !!}</a>
    </section>
@endauth
@endsection
