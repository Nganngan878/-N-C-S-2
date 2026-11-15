@extends('layouts.auth')

@section('title', 'Đăng nhập nhân viên - An Tâm')

@section('content')
<h1>Đăng nhập nhân viên</h1>
<p>Cổng đăng nhập dành cho nhân viên y tế.</p>

@if ($errors->any())
    <div class="error" role="alert">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('nhan-vien.login.post') }}">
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
    <a href="{{ route('login') }}">Đăng nhập bệnh nhân</a>
</div>
@endsection
