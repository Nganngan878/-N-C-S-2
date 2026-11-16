<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#216b64">
    <title>@yield('tieu_de', 'An Tâm')</title>
    <link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Đến nội dung chính</a>

    <div class="topbar">
        <div class="container">
            <span>{!! icon('heart') !!} An Tâm — chăm sóc sức khỏe trực tuyến</span>
            <a href="{{ route('nhan-vien.login') }}">Dành cho nhân viên y tế {!! icon('arrow') !!}</a>
        </div>
    </div>

    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('trang-chu') }}" aria-label="An Tâm">
                <span class="brand-symbol">{!! icon('cross') !!}</span>
                <span>An<span class="brand-accent">Tâm</span><small>CHĂM SÓC SỨC KHỎE</small></span>
            </a>

            <nav class="main-nav" id="main-nav" aria-label="Điều hướng chính">
                <a href="{{ route('trang-chu') }}" @class(['active' => request()->routeIs('trang-chu')]) @if(request()->routeIs('trang-chu')) aria-current="page" @endif>Trang chủ</a>
                <a href="{{ route('trang-chu') }}#tinh-nang">Khám phá</a>
                <a href="{{ route('bac-si.index') }}" @class(['active' => request()->routeIs('bac-si.*')]) @if(request()->routeIs('bac-si.*')) aria-current="page" @endif>Tìm bác sĩ</a>
                <a href="{{ route('chuyen-khoa.index') }}" @class(['active' => request()->routeIs('chuyen-khoa.*')]) @if(request()->routeIs('chuyen-khoa.*')) aria-current="page" @endif>Chuyên khoa</a>
                @guest
                    <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')]) @if(request()->routeIs('login')) aria-current="page" @endif>Đăng nhập</a>
                    <a href="{{ route('dang-ky') }}" @class(['active' => request()->routeIs('dang-ky')]) @if(request()->routeIs('dang-ky')) aria-current="page" @endif>Đăng ký</a>
                @else
                    @if(auth()->user()->vai_tro === \App\Enums\VaiTro::BENH_NHAN)
                        <a href="{{ route('lich-hen.index') }}" @class(['active' => request()->routeIs('lich-hen.*')]) @if(request()->routeIs('lich-hen.*')) aria-current="page" @endif>Lịch hẹn của tôi</a>
                    @elseif(auth()->user()->vai_tro === \App\Enums\VaiTro::NHAN_VIEN)
                        <a href="{{ route('nhan-vien.dashboard') }}" @class(['active' => request()->routeIs('nhan-vien.dashboard')]) @if(request()->routeIs('nhan-vien.dashboard')) aria-current="page" @endif>Bảng điều khiển</a>
                        <a href="{{ route('nhan-vien.lich-hen.index') }}" @class(['active' => request()->routeIs('nhan-vien.lich-hen.*')]) @if(request()->routeIs('nhan-vien.lich-hen.*')) aria-current="page" @endif>Quản lý lịch hẹn</a>
                        <a href="{{ route('nhan-vien.benh-nhan.index') }}" @class(['active' => request()->routeIs('nhan-vien.benh-nhan.*')]) @if(request()->routeIs('nhan-vien.benh-nhan.*')) aria-current="page" @endif>Người bệnh</a>
                        <a href="{{ route('nhan-vien.bac-si.index') }}" @class(['active' => request()->routeIs('nhan-vien.bac-si.*')]) @if(request()->routeIs('nhan-vien.bac-si.*')) aria-current="page" @endif>Quản lý bác sĩ</a>
                    @endif
                    <a href="{{ route('trang-chu') }}#tai-khoan">Tài khoản</a>
                @endguest
            </nav>

            @auth
                <form method="POST" action="{{ route('dang-xuat') }}" class="header-logout">
                    @csrf
                    <button type="submit" class="button button-outline header-login">{!! icon('logout') !!} Đăng xuất</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="button header-login">{!! icon('user') !!} Đăng nhập</a>
            @endauth

            <button class="menu-toggle" id="menu-toggle" aria-label="Mở menu" aria-controls="main-nav" aria-expanded="false">
                {!! icon('menu') !!}
            </button>
        </div>
    </header>

    <main id="main-content" class="@yield('main_class', 'page-main')">
        @if (session('thanh_cong'))
            <div class="container">
                <div class="alert alert-success">
                    {!! icon('check') !!}
                    <span>{{ session('thanh_cong') }}</span>
                </div>
            </div>
        @endif
        @if (session('loi'))
            <div class="container">
                <div class="alert alert-danger">
                    {!! icon('alert-circle') !!}
                    <span>{{ session('loi') }}</span>
                </div>
            </div>
        @endif

        @yield('noidung')
    </main>

    <footer class="footer">
        <div class="container footer-bottom">
            <span>© {{ date('Y') }} An Tâm — chăm sóc sức khỏe tận tâm.</span>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
