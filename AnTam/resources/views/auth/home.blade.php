@extends('layouts.app')

@section('tieu_de', 'Tài khoản - An Tâm')
@section('main_class', 'auth-main container')

@section('noidung')
<section class="auth-story">
    <span class="eyebrow">AN TÂM TRÊN MỌI HÀNH TRÌNH</span>
    <h1>Xin chào,<br>{{ auth()->user()->ten_dang_nhap }}.</h1>
    <p>Bạn đã đăng nhập thành công. An Tâm luôn đồng hành cùng sức khỏe của bạn.</p>
</section>

<section class="panel auth-card">
    <span class="eyebrow">TÀI KHOẢN</span>
    <h2>Chào mừng đến với An Tâm</h2>
    <p class="muted">Giao diện đặt lịch và quản lý hồ sơ sẽ được cập nhật tiếp.</p>
    <form method="POST" action="{{ route('dang-xuat') }}">
        @csrf
        <button type="submit" class="button full">Đăng xuất {!! icon('logout') !!}</button>
    </form>
</section>
@endsection
