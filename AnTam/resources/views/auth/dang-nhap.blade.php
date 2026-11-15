@extends('layouts.app')

@section('tieu_de', 'Đăng nhập — An Tâm')
@section('main_class', 'auth-main container')

@section('noidung')
<section class="auth-story">
    <span class="eyebrow">AN TÂM TRÊN MỌI HÀNH TRÌNH</span>
    <h1>Một tài khoản.<br>Chăm sóc trọn vẹn.</h1>
    <p>Chủ động đặt lịch và theo dõi mỗi lần thăm khám của bạn, ở cùng một nơi.</p>
</section>

<section class="panel auth-card">
    <span class="eyebrow">TÀI KHOẢN BỆNH NHÂN</span>
    <h2>Đăng nhập</h2>
    <p class="muted">Chào mừng bạn quay trở lại An Tâm.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            {!! icon('alert-circle') !!}
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Tên đăng nhập
            <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" value="{{ old('ten_dang_nhap') }}" required autofocus autocomplete="username" placeholder="Nhập tên đăng nhập">
        </label>

        <label>Mật khẩu
            <input type="password" id="mat_khau" name="mat_khau" required autocomplete="current-password" placeholder="Nhập mật khẩu">
        </label>

        <label class="checkbox-row">
            <input type="checkbox" name="ghi_nho" value="1">
            <span>Ghi nhớ đăng nhập</span>
        </label>

        <button type="submit" class="button full">Đăng nhập {!! icon('arrow') !!}</button>
    </form>

    <p class="small muted spaced">Chưa có tài khoản? <a href="{{ route('dang-ky') }}" class="text-link">Đăng ký ngay</a></p>
</section>
@endsection
