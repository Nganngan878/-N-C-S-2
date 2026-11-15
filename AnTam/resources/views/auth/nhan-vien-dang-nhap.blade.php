@extends('layouts.app')

@section('tieu_de', 'Đăng nhập nhân viên y tế — An Tâm')
@section('main_class', 'auth-main container')

@section('noidung')
<section class="auth-story">
    <span class="eyebrow">KHU VỰC NHÂN VIÊN Y TẾ</span>
    <h1>Vận hành êm.<br>Chăm sóc trọn vẹn.</h1>
    <p>Cổng đăng nhập dành riêng cho nhân viên y tế An Tâm: quản lý lịch hẹn, hồ sơ người bệnh và đội ngũ bác sĩ.</p>
</section>

<section class="panel auth-card">
    <span class="eyebrow">TÀI KHOẢN NHÂN VIÊN</span>
    <h2>Đăng nhập nhân viên</h2>
    <p class="muted">Dùng tài khoản nội bộ được cấp bởi phòng khám.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            {!! icon('alert-circle') !!}
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('nhan-vien.login.post') }}">
        @csrf
        <label>Tên đăng nhập
            <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" value="{{ old('ten_dang_nhap') }}" required autofocus autocomplete="username" placeholder="Nhập tên đăng nhập nhân viên">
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

    <p class="small muted spaced">Bạn là bệnh nhân? <a href="{{ route('login') }}" class="text-link">Đăng nhập tại đây</a></p>
</section>
@endsection
