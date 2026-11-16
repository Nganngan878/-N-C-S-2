@extends('layouts.app')

@section('tieu_de', 'Thêm bác sĩ — An Tâm')

@section('noidung')
<div class="container">
    <nav class="breadcrumbs" aria-label="Đường dẫn">
        <a href="{{ route('nhan-vien.dashboard') }}">Bảng điều khiển</a>
        {!! icon('chevron') !!}
        <a href="{{ route('nhan-vien.bac-si.index') }}">Quản lý bác sĩ</a>
        {!! icon('chevron') !!}
        <span aria-current="page">Thêm bác sĩ</span>
    </nav>

    <div class="page-heading">
        <h1>Thêm bác sĩ</h1>
        <p>Nhập hồ sơ chuyên môn và ít nhất một khung giờ khám.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            {!! icon('alert-circle') !!}
            <ul class="alert-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="panel booking-panel">
        <form method="POST" action="{{ route('nhan-vien.bac-si.store') }}">
            @csrf

            <h2>Thông tin bác sĩ</h2>
            <div class="form-grid">
                <label for="ho-ten">Họ và tên <span class="req">*</span>
                    <input id="ho-ten" type="text" name="ho_ten" value="{{ old('ho_ten') }}" required minlength="2" maxlength="100">
                </label>
                <label for="ma-chuyen-khoa">Chuyên khoa <span class="req">*</span>
                    <select id="ma-chuyen-khoa" name="ma_chuyen_khoa" required>
                        <option value="">Chọn chuyên khoa</option>
                        @foreach($chuyenKhoa as $ck)
                            <option value="{{ $ck->id }}" @selected(old('ma_chuyen_khoa') == $ck->id)>
                                {{ $ck->ten_chuyen_khoa }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label for="hoc-vi">Học vị <span class="req">*</span>
                    <input id="hoc-vi" type="text" name="hoc_vi" value="{{ old('hoc_vi') }}" required maxlength="50">
                </label>
                <label for="kinh-nghiem">Số năm kinh nghiệm <span class="req">*</span>
                    <input id="kinh-nghiem" type="number" name="kinh_nghiem_nam" value="{{ old('kinh_nghiem_nam', 0) }}" required min="0" max="50">
                </label>
                <label for="gioi-thieu" class="span-2">Giới thiệu
                    <textarea id="gioi-thieu" name="gioi_thieu" rows="4" maxlength="1000">{{ old('gioi_thieu') }}</textarea>
                </label>
                <label for="anh-dai-dien" class="span-2">Ảnh đại diện (URL)
                    <input id="anh-dai-dien" type="url" name="anh_dai_dien" value="{{ old('anh_dai_dien') }}" maxlength="255" placeholder="https://...">
                </label>
            </div>

            <h2>Khung giờ khám</h2>
            <p class="hint">Mỗi khung là một lượt đặt lịch cụ thể, gồm ngày khám và giờ bắt đầu/kết thúc.</p>
            <div id="khung-gio-list">
                @foreach($khungGioCu as $index => $khung)
                    <div class="form-grid khung-gio-row">
                        <label>Ngày khám <span class="req">*</span>
                            <input type="date" name="khung_gio[{{ $index }}][ngay_kham]" value="{{ $khung['ngay_kham'] ?? '' }}" min="{{ today()->toDateString() }}" required>
                        </label>
                        <label>Giờ bắt đầu <span class="req">*</span>
                            <input type="time" name="khung_gio[{{ $index }}][gio_bat_dau]" value="{{ $khung['gio_bat_dau'] ?? '' }}" required>
                        </label>
                        <label>Giờ kết thúc <span class="req">*</span>
                            <input type="time" name="khung_gio[{{ $index }}][gio_ket_thuc]" value="{{ $khung['gio_ket_thuc'] ?? '' }}" required>
                        </label>
                        @if($index > 0)
                            <button type="button" class="button button-outline remove-slot">Xóa khung</button>
                        @endif
                    </div>
                @endforeach
            </div>
            <button type="button" id="add-slot" class="button button-outline">+ Thêm khung giờ</button>

            <div class="form-actions">
                <a href="{{ route('nhan-vien.bac-si.index') }}" class="button button-outline">Về danh sách</a>
                <button type="submit" class="button">{!! icon('check') !!} Lưu hồ sơ</button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
    <script>
        (() => {
            const list = document.getElementById('khung-gio-list');
            const addButton = document.getElementById('add-slot');
            let nextIndex = list.querySelectorAll('.khung-gio-row').length;
            const minDate = '{{ today()->toDateString() }}';

            addButton.addEventListener('click', () => {
                const row = document.createElement('div');
                row.className = 'form-grid khung-gio-row';
                row.innerHTML = `
                    <label>Ngày khám <span class="req">*</span>
                        <input type="date" name="khung_gio[${nextIndex}][ngay_kham]" min="${minDate}" required>
                    </label>
                    <label>Giờ bắt đầu <span class="req">*</span>
                        <input type="time" name="khung_gio[${nextIndex}][gio_bat_dau]" required>
                    </label>
                    <label>Giờ kết thúc <span class="req">*</span>
                        <input type="time" name="khung_gio[${nextIndex}][gio_ket_thuc]" required>
                    </label>
                    <button type="button" class="button button-outline remove-slot">Xóa khung</button>
                `;
                list.appendChild(row);
                nextIndex += 1;
            });

            list.addEventListener('click', (event) => {
                if (event.target.closest('.remove-slot')) {
                    event.target.closest('.khung-gio-row').remove();
                }
            });
        })();
    </script>
@endpush
