<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Đăng nhập - An Tâm')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f2f7f6; color: #203b39; font: 16px/1.5 system-ui, sans-serif; }
        main { width: min(100%, 440px); padding: 32px; border-radius: 16px; background: white; box-shadow: 0 12px 40px #173a3518; }
        h1 { margin: 0 0 8px; font-size: 1.65rem; }
        p { color: #607270; }
        label { display: block; margin: 18px 0 6px; font-weight: 600; }
        input { width: 100%; padding: 12px; border: 1px solid #cbd8d6; border-radius: 8px; font: inherit; }
        button { width: 100%; margin-top: 20px; padding: 12px; border: 0; border-radius: 8px; background: #216b64; color: white; font: inherit; font-weight: 700; cursor: pointer; }
        a { color: #216b64; }
        .error { padding: 10px 12px; border-radius: 8px; background: #fff0ef; color: #9e342c; }
        .links { margin-top: 20px; display: flex; justify-content: space-between; gap: 12px; }
        .checkbox { display: flex; align-items: center; gap: 8px; margin-top: 14px; font-weight: 400; }
        .checkbox input { width: auto; }
    </style>
</head>
<body>
<main>
    @yield('content')
</main>
</body>
</html>
