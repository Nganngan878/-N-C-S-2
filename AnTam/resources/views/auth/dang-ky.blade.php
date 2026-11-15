@extends('layouts.auth')

@section('title', 'Đăng ký bệnh nhân - An Tâm')

@section('content')
<h1>Tạo tài khoản bệnh nhân</h1>
<p>Điền thông tin để bắt đầu sử dụng An Tâm.</p>

@if ($errors->any())
    <div class="error" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('dang-ky') }}">
    @csrf
    <label for="ho_ten">Họ và tên</label>
    <input id="ho_ten" name="ho_ten" value="{{ old('ho_ten') }}" required maxlength="100" autocomplete="name">

    <label for="ngay_sinh">Ngày sinh</label>
    <input id="ngay_sinh" name="ngay_sinh" type="date" value="{{ old('ngay_sinh') }}" required>

    <label for="gioi_tinh">Giới tính</label>
    <select id="gioi_tinh" name="gioi_tinh" required>
        <option value="Nam" @selected(old('gioi_tinh', 'Nam') === 'Nam')>Nam</option>
        <option value="Nữ" @selected(old('gioi_tinh') === 'Nữ')>Nữ</option>
        <option value="Khác" @selected(old('gioi_tinh') === 'Khác')>Khác</option>
    </select>

    <label for="so_dien_thoai">Số điện thoại</label>
    <input id="so_dien_thoai" name="so_dien_thoai" type="tel" value="{{ old('so_dien_thoai') }}" required maxlength="15" autocomplete="tel">

    <label for="dia_chi">Địa chỉ (không bắt buộc)</label>
    <input id="dia_chi" name="dia_chi" value="{{ old('dia_chi') }}" maxlength="255" autocomplete="street-address">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email">

    <label for="ten_dang_nhap">Tên đăng nhập</label>
    <input id="ten_dang_nhap" name="ten_dang_nhap" value="{{ old('ten_dang_nhap') }}" required minlength="3" maxlength="50" pattern="[a-z0-9_]+" autocomplete="username">

    <label for="mat_khau">Mật khẩu</label>
    <input id="mat_khau" name="mat_khau" type="password" required minlength="8" maxlength="128" autocomplete="new-password">

    <label for="mat_khau_confirmation">Xác nhận mật khẩu</label>
    <input id="mat_khau_confirmation" name="mat_khau_confirmation" type="password" required minlength="8" autocomplete="new-password">

    <button type="submit">Đăng ký</button>
</form>

<div class="links">
    <a href="{{ route('login') }}">Đã có tài khoản? Đăng nhập</a>
</div>
@endsection
