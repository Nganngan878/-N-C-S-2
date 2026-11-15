@extends('layouts.auth')

@section('title', 'Đăng nhập bệnh nhân - An Tâm')

@section('content')
<h1>Đăng nhập bệnh nhân</h1>
<p>Nhập thông tin tài khoản An Tâm của bạn.</p>

@if ($errors->any())
    <div class="error" role="alert">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <label for="ten_dang_nhap">Tên đăng nhập</label>
    <input id="ten_dang_nhap" name="ten_dang_nhap" value="{{ old('ten_dang_nhap') }}" required autofocus autocomplete="username">

    <label for="mat_khau">Mật khẩu</label>
    <input id="mat_khau" name="mat_khau" type="password" required autocomplete="current-password">

    <label class="checkbox">
        <input type="checkbox" name="ghi_nho" value="1">
        Ghi nhớ đăng nhập
    </label>
    <button type="submit">Đăng nhập</button>
</form>

<div class="links">
    <a href="{{ route('nhan-vien.login') }}">Đăng nhập nhân viên</a>
    <a href="{{ route('dang-ky') }}">Đăng ký tài khoản</a>
</div>
@endsection
