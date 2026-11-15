@extends('layouts.app')

@section('tieu_de', 'Lịch hẹn của tôi — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Lịch hẹn của tôi</span>
    </nav>

    <div class="page-heading">
        <h1>Lịch hẹn của tôi</h1>
        <p>Theo dõi lịch khám, mã phiếu và trạng thái xử lý.</p>
    </div>

    <form method="GET" action="{{ route('lich-hen.index') }}" class="panel filter-bar appointment-date-filter">
        <label for="ngay-kham">Lọc theo ngày khám
            <input id="ngay-kham" type="date" name="ngay" value="{{ request('ngay') }}">
        </label>
        @if(request()->filled('trang_thai'))
            <input type="hidden" name="trang_thai" value="{{ request('trang_thai') }}">
        @endif
        <button class="button" type="submit">{!! icon('search') !!} Lọc ngày</button>
        @if(request()->hasAny(['ngay', 'trang_thai']))
            <a href="{{ route('lich-hen.index') }}" class="button button-outline">Xóa bộ lọc</a>
        @endif
    </form>

    @php($boLocNgay = request()->filled('ngay') ? ['ngay' => request('ngay')] : [])
    <nav class="tabs" aria-label="Lọc theo trạng thái lịch hẹn">
        <a href="{{ route('lich-hen.index', $boLocNgay) }}" @class(['tab', 'active' => !request('trang_thai')])>Tất cả</a>
        @foreach(\App\Enums\TrangThaiLichHen::cases() as $trangThai)
            <a
                href="{{ route('lich-hen.index', array_merge($boLocNgay, ['trang_thai' => $trangThai->value])) }}"
                @class(['tab', 'active' => request('trang_thai') === $trangThai->value])
            >{{ $trangThai->label() }}</a>
        @endforeach
    </nav>

    @if($lichHen->isEmpty())
        <section class="panel empty-state">
            {!! icon('calendar') !!}
            <h2>
                @if(request()->hasAny(['trang_thai', 'ngay']))
                    Không có lịch hẹn phù hợp với bộ lọc
                @else
                    Bạn chưa có lịch hẹn
                @endif
            </h2>
            <p>Chọn bác sĩ và khung giờ phù hợp để bắt đầu đặt lịch khám.</p>
            <a class="button" href="{{ route('bac-si.index') }}">Tìm bác sĩ {!! icon('arrow') !!}</a>
        </section>
    @else
        <div class="appointment-list">
            @foreach($lichHen as $lh)
                <article class="panel appointment-card">
                    <div class="appointment-card-heading">
                        <div>
                            <span class="eyebrow">MÃ PHIẾU</span>
                            <strong>{{ $lh->phieuDat?->ma_phieu ?? 'Chưa cấp' }}</strong>
                        </div>
                        <span class="sample-pill">{{ $lh->trang_thai->label() }}</span>
                    </div>

                    <h2>{{ $lh->bacSi->ho_ten }}</h2>
                    <p class="muted">{{ $lh->bacSi->chuyenKhoa->ten_chuyen_khoa }}</p>

                    <dl class="details-list">
                        <div>
                            <dt>{!! icon('calendar') !!} Ngày khám</dt>
                            <dd>{{ $lh->ngay_kham->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt>{!! icon('clock') !!} Giờ khám</dt>
                            <dd>{{ \Illuminate\Support\Carbon::parse($lh->gio_kham)->format('H:i') }}</dd>
                        </div>
                        <div>
                            <dt>{!! icon('document') !!} Lý do khám</dt>
                            <dd>{{ \Illuminate\Support\Str::limit($lh->ly_do_kham, 90) }}</dd>
                        </div>
                    </dl>

                    <a class="button button-outline" href="{{ route('lich-hen.show', $lh) }}">Xem chi tiết {!! icon('arrow') !!}</a>
                </article>
            @endforeach
        </div>

        <div class="pagination-wrap">
            {{ $lichHen->links('pagination.custom') }}
        </div>
    @endif
</div>
@endsection
