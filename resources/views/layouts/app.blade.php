<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HMIT UTS')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #e65c00, #f9a825);
            padding: 14px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .navbar-brand {
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-brand .logo {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.25);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }
        .navbar-text { color: rgba(255,255,255,0.9); font-size: 14px; }
        .main-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
            min-height: calc(100vh - 64px);
        }
        .content-box {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.10);
            width: 100%;
            max-width: 560px;
            overflow: hidden;
        }
        .content-header {
            background: linear-gradient(135deg, #e65c00, #f9a825);
            padding: 24px 28px;
            color: #fff;
        }
        .content-header h1 { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .content-header p  { font-size: 13px; opacity: 0.9; }
        .content-body { padding: 28px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 6px; }
        .form-group input,
        .form-group textarea {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #ddd; border-radius: 8px;
            font-size: 14px; outline: none; font-family: inherit;
            transition: border-color 0.2s;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #e65c00;
            box-shadow: 0 0 0 3px rgba(230,92,0,0.1);
        }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .form-error { color: #e53935; font-size: 12px; margin-top: 4px; }
        .btn-primary {
            background: linear-gradient(135deg, #e65c00, #f9a825);
            color: #fff; border: none; padding: 11px 28px;
            border-radius: 8px; font-size: 14px; font-weight: 600;
            cursor: pointer; width: 100%;
            transition: opacity 0.2s, transform 0.1s;
        }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-secondary {
            background: #f0f0f0; color: #555; border: none;
            padding: 10px 20px; border-radius: 8px; font-size: 13px;
            font-weight: 600; cursor: pointer; text-decoration: none;
            display: inline-block; transition: background 0.2s;
        }
        .btn-secondary:hover { background: #e0e0e0; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 13px; }
        .alert-error { background: #ffebee; color: #c62828; border-left: 4px solid #e53935; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #999; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">
            <div class="logo">🎓</div>
            <div>
                <div>HMIT UTS</div>
                <div style="font-size:11px;font-weight:400;opacity:0.85">Himpunan Mahasiswa Informatika</div>
            </div>
        </a>
        <span class="navbar-text">Universitas Teknologi Sumbawa</span>
    </nav>

    <div class="main-wrapper">
        @yield('content')
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} HMIT UTS &mdash; Universitas Teknologi Sumbawa
    </div>

    @stack('scripts')
</body>
</html>