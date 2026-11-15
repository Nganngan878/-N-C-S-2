@extends('layouts.auth')

@section('title', 'Đăng nhập thành công - An Tâm')

@section('content')
<h1>Xin chào, {{ auth()->user()->ten_dang_nhap }}</h1>
<p>Bạn đã đăng nhập thành công vào An Tâm.</p>
<form method="POST" action="{{ route('dang-xuat') }}">
    @csrf
    <button type="submit">Đăng xuất</button>
</form>
@endsection
