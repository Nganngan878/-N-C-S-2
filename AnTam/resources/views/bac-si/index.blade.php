@extends('layouts.app')

@section('tieu_de', 'Tìm bác sĩ — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Tìm bác sĩ</span>
    </nav>
    <div class="page-heading">
        <h1>Tìm bác sĩ</h1>
        <p>Tra cứu theo tên bác sĩ hoặc chuyên khoa, sau đó chọn hồ sơ để xem chi tiết.</p>
    </div>

    <form method="GET" action="{{ route('bac-si.index') }}" class="filter-bar panel">
        <label class="search-field">
            {!! icon('search') !!}
            <input type="search" name="tu_khoa" value="{{ request('tu_khoa') }}" maxlength="100" placeholder="Tên bác sĩ, học vị hoặc chuyên khoa..." aria-label="Từ khóa tìm kiếm">
        </label>
        <label class="select-field">
            <span>Chuyên khoa</span>
            <select name="chuyen_khoa">
                <option value="">Tất cả chuyên khoa</option>
                @foreach($chuyenKhoa as $ck)
                    <option value="{{ $ck->id }}" @selected((string) request('chuyen_khoa') === (string) $ck->id)>{{ $ck->ten_chuyen_khoa }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="button">{!! icon('search') !!} Tìm kiếm</button>
        @if(request()->hasAny(['tu_khoa', 'chuyen_khoa']))
            <a href="{{ route('bac-si.index') }}" class="button button-outline">Xóa lọc</a>
        @endif
    </form>

    <div class="results-heading">
        <span>Danh sách bác sĩ <strong>· {{ $bacSi->total() }} bác sĩ</strong></span>
        <span class="muted">Lựa chọn theo chuyên môn của bạn</span>
    </div>

    @if($bacSi->isEmpty())
        <div class="panel empty-state">
            {!! icon('search') !!}
            <h2>Không tìm thấy bác sĩ phù hợp</h2>
            <p>Hãy thử thay đổi từ khóa hoặc chọn chuyên khoa khác.</p>
        </div>
    @else
        <div class="doctor-grid">
            @foreach($bacSi as $bs)
                <article class="doctor-card">
                    <a href="{{ route('bac-si.show', $bs) }}" class="doctor-photo" aria-label="Xem thông tin {{ $bs->ho_ten }}">
                        <span class="image-placeholder" role="img" aria-label="Chưa có ảnh bác sĩ"></span>
                    </a>
                    <div class="doctor-card-body">
                        <div class="doctor-card-heading">
                            <h3><a href="{{ route('bac-si.show', $bs) }}">{{ $bs->ho_ten }}</a></h3>
                            <span class="profile-number">{{ str_pad((string) ($bacSi->firstItem() + $loop->index), 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <span class="eyebrow">{{ $bs->chuyenKhoa->ten_chuyen_khoa }}</span>
                        <div class="doctor-info">
                            <span>{!! icon('stethoscope') !!} {{ $bs->kinh_nghiem_nam }} năm kinh nghiệm</span>
                            <span>{!! icon('location') !!} {{ $bs->hoc_vi }}</span>
                        </div>
                        <div class="doctor-card-bottom">
                            <span>Chuyên môn<strong>{{ $bs->chuyenKhoa->ten_chuyen_khoa }}</strong></span>
                            <a class="button button-outline" href="{{ route('bac-si.show', $bs) }}">Xem hồ sơ {!! icon('arrow') !!}</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination-wrap">
            {{ $bacSi->links('pagination.custom') }}
        </div>
    @endif
</div>
@endsection
