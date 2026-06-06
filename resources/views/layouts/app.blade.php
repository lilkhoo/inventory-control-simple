<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Inventory Control' }} | Stoqqy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-w: 260px;
            --top-h: 60px;
            --bg: #f4f6f9;
            --sidebar-bg: #1e2535;
            --sidebar-hover: #283040;
            --sidebar-active: #2d3a50;
            --accent: #4f6ef7;
            --accent-dark: #3d5ce5;
            --accent-light: #eef1fe;
            --green: #22c55e;
            --green-bg: #f0fdf4;
            --red: #ef4444;
            --red-bg: #fef2f2;
            --yellow: #eab308;
            --yellow-bg: #fefce8;
            --purple: #8b5cf6;
            --purple-bg: #f5f3ff;
            --white: #ffffff;
            --text: #1e293b;
            --text-2: #64748b;
            --border: #e2e8f0;
            --card-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            --card-shadow-hover: 0 4px 12px rgba(0,0,0,0.08), 0 2px 4px rgba(0,0,0,0.04);
        }

        * { box-sizing: border-box; }

        body { margin: 0; font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif; background: var(--bg); color: var(--text); font-size: 13.5px; line-height: 1.5; }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0; width: var(--sidebar-w);
            height: 100vh; background: var(--sidebar-bg); z-index: 1000;
            display: flex; flex-direction: column;
            transition: width 0.3s;
        }

        .sidebar-logo {
            display: flex; align-items: center; gap: 10px;
            padding: 0 20px; height: var(--top-h);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            text-decoration: none; flex-shrink: 0;
        }
        .sidebar-logo .logo-icon {
            width: 32px; height: 32px; background: var(--accent);
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 16px;
        }
        .sidebar-logo .logo-text { color: #fff; font-weight: 700; font-size: 17px; letter-spacing: -0.3px; }
        .sidebar-logo .logo-sub { color: rgba(255,255,255,0.4); font-size: 10px; font-weight: 400; margin-left: auto; }

        .sidebar-section { padding: 6px 0; flex: 1; overflow-y: auto; }
        .sidebar-label {
            padding: 8px 20px 4px; font-size: 10.5px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.1em;
            color: rgba(255,255,255,0.25);
        }
        .sidebar-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 20px; margin: 1px 8px; border-radius: 8px;
            color: rgba(255,255,255,0.55); text-decoration: none;
            font-size: 13.5px; transition: all 0.15s; cursor: pointer;
        }
        .sidebar-item:hover { background: var(--sidebar-hover); color: rgba(255,255,255,0.9); }
        .sidebar-item.active { background: var(--accent); color: #fff; }
        .sidebar-item i { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }

        .sidebar-footer {
            padding: 12px 16px; border-top: 1px solid rgba(255,255,255,0.06); flex-shrink: 0;
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 10px; padding: 8px;
            border-radius: 8px; transition: background 0.15s;
        }
        .sidebar-user:hover { background: rgba(255,255,255,0.06); }
        .sidebar-user .av {
            width: 34px; height: 34px; border-radius: 8px; background: var(--accent);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 13px;
        }
        .sidebar-user .info { flex: 1; min-width: 0; }
        .sidebar-user .name { color: #fff; font-size: 13px; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user .role { color: rgba(255,255,255,0.35); font-size: 11px; }
        .sidebar-user .logout { color: rgba(255,255,255,0.4); font-size: 15px; transition: color 0.15s; }
        .sidebar-user .logout:hover { color: var(--red); }

        /* Main */
        .main { margin-left: var(--sidebar-w); padding-top: var(--top-h); min-height: 100vh; }

        /* Header */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0;
            height: var(--top-h); background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; padding: 0 24px; z-index: 999; gap: 16px;
        }
        .topbar-title { font-size: 15px; font-weight: 600; color: var(--text); }
        .topbar-divider { width: 1px; height: 20px; background: var(--border); }
        .topbar-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--text-2); }
        .topbar-breadcrumb a { color: var(--text-2); text-decoration: none; }
        .topbar-breadcrumb a:hover { color: var(--accent); }
        .topbar-actions { margin-left: auto; display: flex; align-items: center; gap: 8px; }

        /* Content */
        .content { padding: 24px; }

        /* Cards */
        .card-box {
            background: var(--white); border: 1px solid var(--border);
            border-radius: 12px; box-shadow: var(--card-shadow);
            transition: box-shadow 0.2s;
        }
        .card-box:hover { box-shadow: var(--card-shadow-hover); }
        .card-head {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 20px; border-bottom: 1px solid var(--border);
        }
        .card-head-title { font-size: 14px; font-weight: 600; color: var(--text); margin: 0; }
        .card-body { padding: 20px; }
        .card-foot { padding: 12px 20px; border-top: 1px solid var(--border); }

        /* Stat cards */
        .stat-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: 12px; padding: 20px;
            display: flex; align-items: center; gap: 16px;
            box-shadow: var(--card-shadow);
            transition: all 0.2s;
        }
        .stat-card:hover { box-shadow: var(--card-shadow-hover); transform: translateY(-1px); }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 12px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .stat-icon.blue { background: var(--accent-light); color: var(--accent); }
        .stat-icon.green { background: var(--green-bg); color: var(--green); }
        .stat-icon.red { background: var(--red-bg); color: var(--red); }
        .stat-icon.yellow { background: var(--yellow-bg); color: var(--yellow); }
        .stat-icon.purple { background: var(--purple-bg); color: var(--purple); }
        .stat-value { font-size: 24px; font-weight: 700; color: var(--text); line-height: 1.2; letter-spacing: -0.5px; }
        .stat-label { font-size: 12.5px; color: var(--text-2); margin-top: 2px; }
        .stat-trend { font-size: 11px; margin-top: 4px; }

        /* Buttons */
        .btn-accent {
            background: var(--accent); border: none; color: #fff; border-radius: 8px;
            font-size: 13px; font-weight: 500; padding: 7px 16px;
            display: inline-flex; align-items: center; gap: 6px;
            transition: all 0.15s; text-decoration: none;
        }
        .btn-accent:hover { background: var(--accent-dark); color: #fff; }
        .btn-ghost {
            background: transparent; border: 1px solid var(--border); color: var(--text-2);
            border-radius: 8px; font-size: 13px; padding: 7px 14px;
            display: inline-flex; align-items: center; gap: 6px;
            transition: all 0.15s; cursor: pointer; text-decoration: none;
        }
        .btn-ghost:hover { background: var(--bg); color: var(--text); }
        .btn-danger-ghost {
            background: transparent; border: 1px solid var(--border); color: var(--red);
            border-radius: 8px; font-size: 13px; padding: 7px 14px;
            display: inline-flex; align-items: center; gap: 6px;
            transition: all 0.15s; cursor: pointer;
        }
        .btn-danger-ghost:hover { background: var(--red-bg); border-color: var(--red); }
        .btn-icon-sm {
            width: 30px; height: 30px; border-radius: 7px;
            border: 1px solid var(--border); background: transparent;
            display: inline-flex; align-items: center; justify-content: center;
            color: var(--text-2); cursor: pointer; transition: all 0.15s; font-size: 14px;
        }
        .btn-icon-sm:hover { background: var(--bg); color: var(--text); }
        .btn-icon-sm.danger:hover { background: var(--red-bg); color: var(--red); border-color: var(--red); }

        /* Table */
        .table-wrap { overflow-x: auto; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            font-size: 11px; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.06em; color: var(--text-2);
            background: #f8fafc; padding: 10px 16px; text-align: left;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        .data-table tbody td {
            padding: 13px 16px; font-size: 13.5px;
            border-bottom: 1px solid var(--border); vertical-align: middle;
        }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover { background: #fafbfc; }
        .data-table .col-sm { min-width: 120px; }

        /* Badges */
        .badge-pill {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 600;
        }
        .badge-pill.green { background: var(--green-bg); color: #15803d; }
        .badge-pill.red { background: var(--red-bg); color: var(--red); }
        .badge-pill.blue { background: var(--accent-light); color: var(--accent-dark); }
        .badge-pill.purple { background: var(--purple-bg); color: #7c3aed; }
        .badge-pill.yellow { background: var(--yellow-bg); color: #a16207; }
        .badge-pill.gray { background: #f1f5f9; color: #64748b; }

        /* Badge type pills */
        .type-pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 600;
        }
        .type-pill.in { background: var(--green-bg); color: #15803d; }
        .type-pill.out { background: var(--red-bg); color: var(--red); }
        .type-pill.adj { background: var(--accent-light); color: var(--accent-dark); }

        /* Forms */
        .form-label { font-size: 13px; font-weight: 500; color: var(--text); margin-bottom: 5px; }
        .form-control, .form-select {
            border: 1px solid var(--border); border-radius: 8px;
            font-size: 13.5px; padding: 8px 12px; background: var(--white);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,110,247,0.1);
            outline: none;
        }
        .form-control.is-invalid, .form-select.is-invalid { border-color: var(--red); }

        /* Search */
        .search-box {
            display: flex; align-items: center; gap: 8px;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: 8px; padding: 0 12px;
        }
        .search-box input {
            border: none; background: transparent; outline: none;
            font-size: 13.5px; padding: 8px 0; width: 220px; color: var(--text);
        }
        .search-box input::placeholder { color: var(--text-2); }

        /* Modal */
        .modal-content { border: none; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
        .modal-header { background: var(--white); border-bottom: 1px solid var(--border); padding: 16px 24px; }
        .modal-title { font-size: 15px; font-weight: 600; color: var(--text); }
        .modal-body { padding: 24px; }
        .modal-footer { background: var(--bg); border-top: 1px solid var(--border); padding: 14px 24px; }

        /* Alert flash */
        .alert-flash {
            position: fixed; top: 76px; right: 20px; z-index: 3000;
            min-width: 300px; border-radius: 12px; border: none;
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; font-size: 13.5px;
            animation: slideInRight 0.3s ease;
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .alert-flash.success { background: var(--green-bg); color: #15803d; border: 1px solid #bbf7d0; }
        .alert-flash.error { background: var(--red-bg); color: var(--red); border: 1px solid #fecaca; }

        /* Misc */
        .text-muted { color: var(--text-2); }
        .fw-500 { font-weight: 500; }
        .fw-600 { font-weight: 600; }
        .fs-sm { font-size: 12.5px; }
        .page-meta { font-size: 12.5px; color: var(--text-2); }
        .empty-state { text-align: center; padding: 40px 20px; color: var(--text-2); }
        .empty-state i { font-size: 36px; margin-bottom: 12px; display: block; color: #cbd5e1; }
        .divider { border: none; border-top: 1px solid var(--border); margin: 0; }
        .price { font-weight: 600; }

        /* Low stock indicator */
        .stock-ok { color: var(--green); font-weight: 600; }
        .stock-low { color: var(--yellow); font-weight: 600; }
        .stock-out { color: var(--red); font-weight: 600; }

        /* Pagination */
        .pagination-wrap { display: flex; align-items: center; justify-content: space-between; padding: 12px 20px; border-top: 1px solid var(--border); }
        .page-info { font-size: 13px; color: var(--text-2); }
        .pagination { display: flex; gap: 4px; margin: 0; }
        .page-link { border-radius: 8px; font-size: 13px; padding: 5px 11px; border-color: var(--border); color: var(--text); }
        .page-link:hover { background: var(--bg); color: var(--accent); border-color: var(--accent); }
        .page-item.active .page-link { background: var(--accent); border-color: var(--accent); color: #fff; }

        /* Filter bar */
        .filter-bar {
            display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        }

        /* Product row */
        .product-name { font-weight: 600; font-size: 13.5px; color: var(--text); }
        .product-sku { font-size: 11.5px; color: var(--text-2); margin-top: 1px; font-family: monospace; }

        /* Action cell */
        .action-cell { display: flex; align-items: center; gap: 4px; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .topbar { left: 0; }
        }
    </style>
</head>
<body>

@auth
<aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-logo">
        <div class="logo-icon"><i class="bi bi-box-seam"></i></div>
        <span class="logo-text">Stoqqy</span>
        <span class="logo-sub">v1.0</span>
    </a>

    <div class="sidebar-section">
        @if(auth()->user()->isAdminGudang)
        <div class="sidebar-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="{{ route('products.index') }}" class="sidebar-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i> Produk
        </a>
        <a href="{{ route('transactions.index') }}" class="sidebar-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> Transaksi
        </a>

        <div class="sidebar-label" style="margin-top:12px;">Referensi</div>
        <a href="{{ route('categories.index') }}" class="sidebar-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tag"></i> Kategori
        </a>
        <a href="{{ route('brands.index') }}" class="sidebar-item {{ request()->routeIs('brands.*') ? 'active' : '' }}">
            <i class="bi bi-award"></i> Brand
        </a>
        <a href="{{ route('suppliers.index') }}" class="sidebar-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Supplier
        </a>
        @elseif(auth()->user()->isPemilik)
        <div class="sidebar-label">Laporan</div>
        <a href="{{ route('reports.index') }}" class="sidebar-item {{ request()->routeIs('reports.index') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan
        </a>
        <a href="{{ route('reports.stock') }}" class="sidebar-item {{ request()->routeIs('reports.stock') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Laporan Stok
        </a>
        <a href="{{ route('reports.supplier') }}" class="sidebar-item {{ request()->routeIs('reports.supplier') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Laporan Supplier
        </a>

        <div class="sidebar-label" style="margin-top:12px;">View Only</div>
        <a href="{{ route('products.index') }}" class="sidebar-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i> Produk
        </a>
        <a href="{{ route('transactions.index') }}" class="sidebar-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> Transaksi
        </a>
        @elseif(auth()->user()->isKaryawan)
        <div class="sidebar-label">View Only</div>
        <a href="{{ route('products.index') }}" class="sidebar-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i> Produk
        </a>
        <a href="{{ route('transactions.index') }}" class="sidebar-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> Transaksi
        </a>
        @endif
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="av">{{ substr(auth()->user()->name, 0, 1) }}</div>
            <div class="info">
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">{{ auth()->user()->role_label }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link p-0 text-decoration-none logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<div class="main">
    <header class="topbar">
        <button class="btn-icon-sm d-md-none" onclick="document.getElementById('sidebar').classList.toggle('open')">
            <i class="bi bi-list"></i>
        </button>
        <div class="topbar-title">{{ $title ?? 'Dashboard' }}</div>
        <div class="topbar-divider"></div>
        <div class="topbar-breadcrumb">
            <a href="{{ route('dashboard') }}"><i class="bi bi-house"></i></a>
            <i class="bi bi-chevron-right" style="font-size:10px"></i>
            <span>{{ $title ?? 'Dashboard' }}</span>
        </div>
        <div class="topbar-actions">
            <div class="search-box">
                <i class="bi bi-search text-muted" style="font-size:14px"></i>
                <input type="text" placeholder="Cari...">
            </div>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>
</div>
@endauth

@guest
@yield('content')
@endguest

@if(session('success'))
<div class="alert alert-flash success">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-flash error">
    <i class="bi bi-x-circle-fill"></i> {{ session('error') }}
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => { const al = document.querySelector('.alert-flash'); if(al) al.remove(); }, 3500);
</script>
</body>
</html>
