<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Đăng nhập Quản trị - Hucestore')</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        :root{--c:#ff523b;--d:#563434;--bg:#f5f6fa}
        body{font-family:'Be Vietnam Pro',sans-serif;background:var(--bg);color:#555;font-size:14px;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .auth-box{background:#fff;border-radius:10px;box-shadow:0 0 24px rgba(0,0,0,.07);padding:32px 28px;width:100%;max-width:400px;border-top:4px solid var(--c)}
        .brand{text-align:center;font-size:22px;font-weight:700;color:#222;margin-bottom:6px}.brand b{color:var(--c)}
        .sub{text-align:center;font-size:13px;color:#888;margin-bottom:22px}
        .fg{margin-bottom:14px}.fg label{display:block;margin-bottom:5px;font-weight:500;color:#333}
        input{font:inherit;border:1px solid #ccc;border-radius:5px;padding:9px 12px;outline:none;width:100%}
        input:focus{border-color:var(--c)}
        .btn{width:100%;background:var(--c);color:#fff;padding:10px 20px;border:0;border-radius:30px;cursor:pointer;font:inherit;font-weight:500;transition:background .3s;margin-top:6px}
        .btn:hover{background:var(--d)}
        .alert-err{padding:10px 12px;background:#fff3f1;border:1px solid var(--c);border-radius:6px;color:#c0392b;font-size:13px;margin-bottom:14px}
        .back-link{display:block;text-align:center;margin-top:16px;font-size:13px;color:#777;text-decoration:none}
        .back-link:hover{color:var(--c)}
    </style>
    @stack('styles')
</head>
<body>
    <div class="auth-box">
        <div class="brand"><b>Huce</b>store Admin</div>
        <div class="sub">Hệ thống quản trị cửa hàng</div>

        @if ($errors->any())
            <div class="alert-err">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')

        <a href="{{ url('/') }}" class="back-link">← Quay lại trang chủ cửa hàng</a>
    </div>
    @stack('scripts')
</body>
</html>