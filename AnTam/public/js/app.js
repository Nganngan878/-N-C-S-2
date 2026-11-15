/* An Tâm — tương tác tối thiểu cho menu và biểu mẫu. */
(function () {
    'use strict';

    // Menu trên điện thoại.
    var menuToggle = document.getElementById('menu-toggle');
    var mainNav = document.getElementById('main-nav');

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function () {
            var moMenu = mainNav.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', moMenu ? 'true' : 'false');
        });

        mainNav.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                mainNav.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Tự ẩn thông báo sau 6 giây.
    document.querySelectorAll('.alert-success').forEach(function (alert) {
        window.setTimeout(function () {
            alert.style.transition = 'opacity .4s';
            alert.style.opacity = '0';
            window.setTimeout(function () { alert.remove(); }, 400);
        }, 6000);
    });

    // Kiểm tra mật khẩu nhập lại ngay trên trình duyệt.
    var matKhau = document.getElementById('mat_khau');
    var nhapLai = document.getElementById('mat_khau_confirmation');

    if (matKhau && nhapLai) {
        var kiemTra = function () {
            if (!nhapLai.value) {
                nhapLai.setCustomValidity('');
                return;
            }
            nhapLai.setCustomValidity(
                nhapLai.value !== matKhau.value ? 'Mật khẩu nhập lại không khớp.' : ''
            );
        };

        matKhau.addEventListener('input', kiemTra);
        nhapLai.addEventListener('input', kiemTra);
    }

    // Tự chọn ngày mặc định cho ô lọc ngày nếu trống.
    document.querySelectorAll('input[type="date"]').forEach(function (input) {
        if (input.name === 'ngay' && !input.min) {
            input.min = new Date().toISOString().slice(0, 10);
        }
    });
})();
