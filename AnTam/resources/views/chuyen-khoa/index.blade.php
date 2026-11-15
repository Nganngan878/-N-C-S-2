@extends('layouts.app')

@section('tieu_de', 'Tra cứu chuyên khoa — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Tra cứu chuyên khoa</span>
    </nav>
    <div class="page-heading">
        <h1>Tra cứu chuyên khoa</h1>
        <p>Tìm chuyên khoa phù hợp và xem danh sách bác sĩ theo chuyên môn.</p>
    </div>

    <form method="GET" action="{{ route('chuyen-khoa.index') }}" class="filter-bar panel">
        <label class="search-field">
            {!! icon('search') !!}
            <input type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" maxlength="100" placeholder="Nhập tên chuyên khoa..." aria-label="Tên chuyên khoa">
        </label>
        <button type="submit" class="button">{!! icon('search') !!} Tìm chuyên khoa</button>
        @if(request()->filled('tu_khoa'))
            <a href="{{ route('chuyen-khoa.index') }}" class="button button-outline">Xóa tìm kiếm</a>
        @endif
    </form>

    @if($chuyenKhoa->isEmpty())
        <div class="panel empty-state">
            {!! icon('search') !!}
            <h2>Không tìm thấy chuyên khoa</h2>
            <p>Hãy kiểm tra từ khóa hoặc thử tìm với tên khác.</p>
        </div>
    @else
        <div class="specialty-grid specialty-page">
            @foreach($chuyenKhoa as $ck)
                <a class="specialty-card" href="{{ route('bac-si.index', ['chuyen_khoa' => $ck->id]) }}">
                    <span class="specialty-icon">{!! icon_chuyen_khoa($ck->icon) !!}</span>
                    <h3>{{ $ck->ten_chuyen_khoa }}</h3>
                    <span>{{ $ck->bac_si_count }} bác sĩ {!! icon('arrow') !!}</span>
                    @if($ck->mo_ta)
                        <p class="small muted specialty-description">{{ $ck->mo_ta }}</p>
                    @endif
                </a>
            @endforeach
        </div>
        <div class="pagination-wrap">
            {{ $chuyenKhoa->links('pagination.custom') }}
        </div>
    @endif
</div>
@endsection
