@extends('layouts.app')

@section('tieu_de', 'Đăng ký — An Tâm')
@section('main_class', 'auth-main container')

@section('noidung')
<section class="auth-story">
    <span class="eyebrow">AN TÂM TRÊN MỌI HÀNH TRÌNH</span>
    <h1>Một tài khoản.<br>Chăm sóc trọn vẹn.</h1>
    <p>Chủ động đặt lịch và theo dõi mỗi lần thăm khám của bạn, ở cùng một nơi.</p>
</section>

<section class="panel auth-card">
    <span class="eyebrow">TÀI KHOẢN BỆNH NHÂN</span>
    <h2>Tạo tài khoản</h2>
    <p class="muted">Điền thông tin để bắt đầu hành trình chăm sóc sức khỏe.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            {!! icon('alert-circle') !!}
            <ul class="alert-list">
                @foreach($errors->all() as $loi)
                    <li>{{ $loi }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('dang-ky') }}" class="auth-form">
        @csrf
        <label>Họ và tên <span class="req">*</span>
            <input type="text" id="ho_ten" name="ho_ten" value="{{ old('ho_ten') }}" required maxlength="100" autocomplete="name" placeholder="Nhập họ và tên">
        </label>

        <label>Ngày sinh <span class="req">*</span>
            <input type="date" id="ngay_sinh" name="ngay_sinh" value="{{ old('ngay_sinh') }}" required>
        </label>

        <label>Giới tính <span class="req">*</span>
            <select id="gioi_tinh" name="gioi_tinh" required>
                <option value="Nam" @selected(old('gioi_tinh', 'Nam') === 'Nam')>Nam</option>
                <option value="Nữ" @selected(old('gioi_tinh') === 'Nữ')>Nữ</option>
                <option value="Khác" @selected(old('gioi_tinh') === 'Khác')>Khác</option>
            </select>
        </label>

        <label>Số điện thoại <span class="req">*</span>
            <input type="tel" id="so_dien_thoai" name="so_dien_thoai" value="{{ old('so_dien_thoai') }}" required maxlength="15" autocomplete="tel" placeholder="Nhập số điện thoại">
        </label>

        <label>Địa chỉ
            <input type="text" id="dia_chi" name="dia_chi" value="{{ old('dia_chi') }}" maxlength="255" placeholder="Nhập địa chỉ (không bắt buộc)">
        </label>

        <label>Email <span class="req">*</span>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="ban@example.com">
        </label>

        <label>Tên đăng nhập <span class="req">*</span>
            <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" value="{{ old('ten_dang_nhap') }}" required minlength="3" maxlength="50" pattern="[a-z0-9_]+" title="Chỉ chữ thường, số và dấu gạch dưới" autocomplete="username" placeholder="Nhập tên đăng nhập">
            <small class="hint">3-50 ký tự, chỉ chữ thường, số và dấu gạch dưới.</small>
        </label>

        <label>Mật khẩu <span class="req">*</span>
            <input type="password" id="mat_khau" name="mat_khau" required minlength="8" autocomplete="new-password" placeholder="Nhập mật khẩu">
        </label>

        <label>Xác nhận mật khẩu <span class="req">*</span>
            <input type="password" id="mat_khau_confirmation" name="mat_khau_confirmation" required minlength="8" autocomplete="new-password" placeholder="Nhập lại mật khẩu">
        </label>

        <button type="submit" class="button full">Đăng ký {!! icon('arrow') !!}</button>
    </form>

    <p class="small muted spaced">Đã có tài khoản? <a href="{{ route('login') }}" class="text-link">Đăng nhập</a></p>
</section>
@endsection
