<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Quản trị')</title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { min-height: 100vh; background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background: #343a40;
            width: 240px;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            padding-top: 60px;
        }
        .sidebar a {
            display: block;
            color: #adb5bd;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 14px;
        }
        .sidebar a:hover, .sidebar a.active { background: #495057; color: #fff; }
        .sidebar .nav-header {
            color: #6c757d;
            padding: 10px 20px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .sidebar .collapse-menu { padding-left: 15px; }
        .topbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 200;
            height: 56px;
            background: #007bff;
            display: flex;
            align-items: center;
            padding: 0 20px;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
        .main-content {
            margin-left: 240px;
            padding: 76px 24px 24px;
        }
        .nav-header-brand { color: #fff; font-size: 20px; margin-right: 20px; }
    </style>
</head>
<body>

{{-- Topbar --}}
<div class="topbar">
    <span>&#9776;</span>
    <span class="ml-3">Admin Panel</span>
</div>

{{-- Sidebar --}}
<div class="sidebar">
    <div class="nav-header">Dashboard</div>
    <a href="{{ route('category.index') }}"><i class="fas fa-home mr-2"></i> Trang chủ</a>

    <div class="nav-header">Quản lý</div>

    <a href="#menuCategory" data-toggle="collapse" class="{{ request()->routeIs('category.*') ? 'active' : '' }}">
        <i class="fas fa-tags mr-2"></i> Quản lý Danh mục <i class="fas fa-angle-down float-right mt-1"></i>
    </a>
    <div id="menuCategory" class="collapse {{ request()->routeIs('category.*') ? 'show' : '' }}">
        <div class="collapse-menu">
            <a href="{{ route('category.index') }}" class="{{ request()->routeIs('category.index') ? 'active' : '' }}">
                <i class="fas fa-list mr-2"></i> Xem danh sách
            </a>
            <a href="{{ route('category.create') }}" class="{{ request()->routeIs('category.create') ? 'active' : '' }}">
                <i class="fas fa-plus mr-2"></i> Thêm mới
            </a>
        </div>
    </div>

    <a href="#menuProduct" data-toggle="collapse" class="{{ request()->routeIs('product.*') ? 'active' : '' }}">
        <i class="fas fa-box mr-2"></i> Quản lý Sản phẩm <i class="fas fa-angle-down float-right mt-1"></i>
    </a>
    <div id="menuProduct" class="collapse {{ request()->routeIs('product.*') ? 'show' : '' }}">
        <div class="collapse-menu">
            <a href="{{ route('product.index') }}" class="{{ request()->routeIs('product.index') ? 'active' : '' }}">
                <i class="fas fa-list mr-2"></i> Xem danh sách
            </a>
            <a href="{{ route('product.create') }}" class="{{ request()->routeIs('product.create') ? 'active' : '' }}">
                <i class="fas fa-plus mr-2"></i> Thêm mới
            </a>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="main-content">
    @yield('content')
</div>

<!-- Bootstrap 4 JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
