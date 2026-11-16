@extends('layouts.app')

@section('tieu_de', 'Bảng điều khiển nhân viên — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('trang-chu') }}">Trang chủ</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Bảng điều khiển nhân viên</span>
    </nav>

    <div class="staff-page-heading">
        <div>
            <span class="eyebrow">TỔNG QUAN</span>
            <h1>Bảng điều khiển</h1>
            <p>Theo dõi lịch khám, yêu cầu chờ duyệt và hoạt động trong ngày.</p>
        </div>
        <div>
            <a class="button" href="{{ route('nhan-vien.lich-hen.index') }}">Quản lý lịch hẹn {!! icon('arrow') !!}</a>
            <a class="button button-outline" href="{{ route('nhan-vien.bac-si.index') }}">Quản lý bác sĩ</a>
        </div>
    </div>

    <section class="stat-grid" aria-label="Thống kê lịch hẹn">
        <article class="panel stat-card">
            <span class="quick-icon">{!! icon('document') !!}</span>
            <div>
                <span>Tổng lịch hẹn</span>
                <strong>{{ $thongKe['tong_lich_hen'] }}</strong>
            </div>
        </article>
        <article class="panel stat-card">
            <span class="quick-icon">{!! icon('clock') !!}</span>
            <div>
                <span>Chờ duyệt</span>
                <strong>{{ $thongKe['cho_duyet'] }}</strong>
            </div>
        </article>
        <article class="panel stat-card">
            <span class="quick-icon">{!! icon('check') !!}</span>
            <div>
                <span>Đã duyệt</span>
                <strong>{{ $thongKe['da_duyet'] }}</strong>
            </div>
        </article>
        <article class="panel stat-card">
            <span class="quick-icon">{!! icon('calendar') !!}</span>
            <div>
                <span>Lịch khám hôm nay</span>
                <strong>{{ $thongKe['hom_nay'] }}</strong>
            </div>
        </article>
    </section>

    <div class="dashboard-charts">
        <section class="panel chart-panel">
            <h2>Lịch hẹn trong tuần</h2>
            <p class="muted small">{{ $batDauTuan->format('d/m/Y') }} – {{ $ketThucTuan->format('d/m/Y') }}</p>
            <ol class="weekly-bars" aria-label="Số lịch hẹn theo ngày trong tuần">
                @foreach($lichTrongTuan as $ngay)
                    <li>
                        <span>{{ $ngay['nhan'] }}</span>
                        <div class="weekly-bar-track" aria-hidden="true">
                            <span class="weekly-bar" style="--bar-height: {{ $ngay['phan_tram'] }}%"></span>
                        </div>
                        <strong>{{ $ngay['so_luong'] }}</strong>
                        <small>{{ $ngay['ngay'] }}</small>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="panel status-chart">
            <h2>Trạng thái lịch hẹn</h2>
            <div class="chart-key">
                @foreach($thongKeTrangThai as $trangThai)
                    <span>
                        <i class="{{ $trangThai['class'] }}" aria-hidden="true"></i>
                        {{ $trangThai['label'] }}
                        <strong>{{ $trangThai['so_luong'] }}</strong>
                    </span>
                @endforeach
            </div>
        </section>
    </div>

    <section class="panel table-panel dashboard-table">
        <div class="panel-heading">
            <div>
                <h2>Lịch khám hôm nay</h2>
                <p class="muted small">{{ $thongKe['hom_nay'] }} lịch hẹn</p>
            </div>
            <a href="{{ route('nhan-vien.lich-hen.index', ['ngay' => today()->toDateString()]) }}" class="text-link">
                Xem danh sách {!! icon('arrow') !!}
            </a>
        </div>

        <div class="table-scroll">
            <table>
                <caption class="sr-only">Lịch khám trong ngày hôm nay</caption>
                <thead>
                    <tr>
                        <th scope="col">Mã phiếu</th>
                        <th scope="col">Người bệnh</th>
                        <th scope="col">Bác sĩ</th>
                        <th scope="col">Giờ khám</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lichHenHomNay as $lh)
                        <tr>
                            <td>{{ $lh->phieuDat?->ma_phieu ?? '—' }}</td>
                            <td>{{ $lh->benhNhan->ho_ten }}</td>
                            <td>{{ $lh->bacSi->ho_ten }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($lh->gio_kham)->format('H:i') }}</td>
                            <td><span class="sample-pill">{{ $lh->trang_thai->label() }}</span></td>
                            <td><a href="{{ route('nhan-vien.lich-hen.show', $lh) }}" class="text-link">Mở</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-table">
                                {!! icon('calendar') !!}
                                Hôm nay chưa có lịch hẹn.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel table-panel dashboard-table">
        <div class="panel-heading">
            <div>
                <h2>Yêu cầu chờ duyệt</h2>
                <p class="muted small">{{ $thongKe['cho_duyet'] }} yêu cầu</p>
            </div>
            <a href="{{ route('nhan-vien.lich-hen.index', ['trang_thai' => \App\Enums\TrangThaiLichHen::CHO_DUYET->value]) }}" class="text-link">
                Xem hàng chờ {!! icon('arrow') !!}
            </a>
        </div>

        <div class="table-scroll">
            <table>
                <caption class="sr-only">Các yêu cầu đặt lịch đang chờ duyệt</caption>
                <thead>
                    <tr>
                        <th scope="col">Mã phiếu</th>
                        <th scope="col">Người bệnh</th>
                        <th scope="col">Bác sĩ</th>
                        <th scope="col">Ngày và giờ khám</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($choDuyet as $lh)
                        <tr>
                            <td>{{ $lh->phieuDat?->ma_phieu ?? '—' }}</td>
                            <td>{{ $lh->benhNhan->ho_ten }}</td>
                            <td>{{ $lh->bacSi->ho_ten }}</td>
                            <td>
                                {{ $lh->ngay_kham->format('d/m/Y') }}
                                {{ \Illuminate\Support\Carbon::parse($lh->gio_kham)->format('H:i') }}
                            </td>
                            <td><a href="{{ route('nhan-vien.lich-hen.show', $lh) }}" class="text-link">Xử lý</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-table">
                                {!! icon('check') !!}
                                Không còn yêu cầu chờ duyệt.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
