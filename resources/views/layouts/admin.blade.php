<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin HMIT')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; color: #333; }
        .admin-navbar {
            background: linear-gradient(135deg, #bf360c, #e65c00);
            padding: 14px 30px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .admin-navbar .brand { color: #fff; font-size: 17px; font-weight: 700; }
        .admin-navbar .nav-links { display: flex; align-items: center; gap: 16px; }
        .admin-navbar a {
            color: rgba(255,255,255,0.9); text-decoration: none;
            font-size: 14px; font-weight: 500;
            padding: 6px 12px; border-radius: 6px; transition: background 0.2s;
        }
        .admin-navbar a:hover, .admin-navbar a.active { background: rgba(255,255,255,0.2); color: #fff; }
        .admin-navbar form button {
            background: rgba(255,255,255,0.15); color: #fff;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 6px 14px; border-radius: 6px; font-size: 13px; cursor: pointer;
        }
        .admin-navbar form button:hover { background: rgba(255,255,255,0.3); }
        .admin-container { max-width: 900px; margin: 36px auto; padding: 0 20px; }
        .page-title { font-size: 22px; font-weight: 700; color: #e65c00; margin-bottom: 20px; }
        .card { background: #fff; border-radius: 12px; box-shadow: 0 3px 15px rgba(0,0,0,0.08); overflow: hidden; }
        .card-header {
            background: linear-gradient(135deg, #e65c00, #f9a825);
            padding: 16px 24px; color: #fff; font-weight: 700; font-size: 15px;
        }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: #fff8f0; padding: 12px 16px;
            text-align: left; font-size: 13px; font-weight: 600;
            color: #e65c00; border-bottom: 2px solid #ffe0b2;
        }
        tbody td { padding: 12px 16px; font-size: 13px; border-bottom: 1px solid #f5f5f5; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fffaf5; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-pending  { background: #fff3e0; color: #e65c00; }
        .badge-diterima { background: #e8f5e9; color: #2e7d32; }
        .empty-state { text-align: center; padding: 48px 20px; color: #aaa; }
        .empty-state .icon { font-size: 40px; margin-bottom: 12px; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #43a047; }
        .btn-success {
            background: #43a047; color: #fff; border: none;
            padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;
        }
        .btn-success:hover { opacity: 0.85; }
        .btn-danger {
            background: #e53935; color: #fff; border: none;
            padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;
        }
        .btn-danger:hover { opacity: 0.85; }
        .action-btns { display: flex; gap: 6px; flex-wrap: wrap; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #bbb; }
    </style>
</head>
<body>
    <nav class="admin-navbar">
        <div class="brand">Admin Panel HMIT UTS</div>
        <div class="nav-links">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📋 Pendaftar</a>
            <a href="{{ route('admin.aspirasi') }}" class="{{ request()->routeIs('admin.aspirasi') ? 'active' : '' }}">💬 Aspirasi</a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit">🚪 Keluar</button>
            </form>
        </div>
    </nav>

    <div class="admin-container">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @yield('content')
    </div>

    <div class="footer">&copy; {{ date('Y') }} HMIT UTS</div>
</body>
</html>