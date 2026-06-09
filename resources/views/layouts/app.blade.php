<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ShopZone Bangla Puzzle Limited - Your one-stop e-commerce destination for all categories of products.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShopZone Bangla Puzzle Limited') | E-Commerce Platform</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary:   #4f46e5;
            --primary-d: #3730a3;
            --secondary: #06b6d4;
            --accent:    #f59e0b;
            --success:   #10b981;
            --danger:    #ef4444;
            --dark:      #f8fafc;
            --dark-card: #ffffff;
            --dark-border:#e2e8f0;
            --muted:     #64748b;
            --light-bg:  #f1f5f9;
            --sidebar-w: 270px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark);
            color: #334155;
            min-height: 100vh;
        }

        .main-navbar {
            background: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid var(--dark-border);
            position: sticky; top: 0; z-index: 1040;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .main-navbar .navbar-brand {
            font-size: 1.5rem; font-weight: 800; letter-spacing: -0.5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .main-navbar .nav-link {
            color: #475569 !important; font-weight: 500;
            border-radius: 8px; padding: 6px 12px !important;
            transition: all .2s;
        }
        .main-navbar .nav-link:hover,
        .main-navbar .nav-link.active {
            color: var(--primary) !important;
            background: rgba(79,70,229,.1);
        }
        .navbar-toggler { border-color: var(--dark-border); }
        .navbar-toggler-icon { filter: invert(0); }

        .page-wrapper { display: flex; min-height: calc(100vh - 68px); }

        .sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            background: var(--dark-card);
            border-right: 1px solid var(--dark-border);
            padding: 24px 16px;
            position: sticky;
            top: 68px;
            height: calc(100vh - 68px);
            overflow-y: auto;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: var(--dark-border); border-radius: 4px; }

        .sidebar .sidebar-title {
            font-size: .65rem; font-weight: 700; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--muted); margin-bottom: 10px;
        }
        .sidebar .nav-link {
            color: #475569; font-size: .875rem; padding: 7px 12px;
            border-radius: 8px; display: flex; align-items: center; gap: 8px;
            transition: all .2s; font-weight: 500;
        }
        .sidebar .nav-link:hover { color: var(--primary); background: rgba(79,70,229,.1); }
        .sidebar .nav-link.active-cat { color: #fff; background: var(--primary); }
        .sidebar .category-section { margin-bottom: 8px; }
        .sidebar .category-section .cat-header {
            font-weight: 600; font-size: .8rem; color: #334155;
            padding: 5px 12px; border-radius: 6px; cursor: pointer;
            display: flex; align-items: center; gap: 6px;
        }
        .sidebar .category-section .sub-list { padding-left: 8px; }

        .main-content { flex: 1; padding: 28px 32px; min-width: 0; }

        .product-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 16px; overflow: hidden;
            transition: transform .25s, box-shadow .25s, border-color .25s;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,.4);
            border-color: var(--primary);
        }
        .product-card .card-img-top {
            width: 100%; height: 220px; object-fit: cover;
        }
        .product-card .card-body { padding: 18px; }
        .product-card .product-name {
            font-weight: 700; font-size: 1rem;
            color: #0f172a; margin-bottom: 6px;
        }
        .product-card .price-new {
            font-size: 1.2rem; font-weight: 800;
            color: var(--success);
        }
        .product-card .price-old {
            font-size: .85rem; text-decoration: line-through;
            color: var(--muted);
        }
        .badge-cat {
            background: rgba(79,70,229,.2); color: #a5b4fc;
            border: 1px solid rgba(79,70,229,.35);
            font-size: .7rem; font-weight: 600; border-radius: 20px;
            padding: 3px 10px;
        }
        .badge-sub {
            background: rgba(6,182,212,.15); color: #67e8f9;
            border: 1px solid rgba(6,182,212,.3);
            font-size: .7rem; font-weight: 600; border-radius: 20px;
            padding: 3px 10px;
        }

        .stat-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 16px; padding: 24px;
            display: flex; align-items: center; gap: 18px;
            transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon {
            width: 56px; height: 56px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem;
        }
        .stat-icon.indigo  { background: rgba(79,70,229,.2); color: #818cf8; }
        .stat-icon.cyan    { background: rgba(6,182,212,.2); color: #22d3ee; }
        .stat-icon.amber   { background: rgba(245,158,11,.2); color: #fbbf24; }
        .stat-value { font-size: 2rem; font-weight: 800; line-height: 1; }
        .stat-label { color: var(--muted); font-size: .85rem; font-weight: 500; margin-top: 4px; }

        .admin-table { background: var(--dark-card); border-radius: 16px; overflow: hidden; }
        .admin-table .table {
            margin: 0; color: #334155;
        }
        .admin-table .table thead tr { background: rgba(79,70,229,.15); }
        .admin-table .table thead th {
            color: #4f46e5; font-size: .75rem; font-weight: 700;
            letter-spacing: .8px; text-transform: uppercase;
            border-bottom: 1px solid var(--dark-border); padding: 14px 16px;
        }
        .admin-table .table tbody td {
            padding: 14px 16px; vertical-align: middle;
            border-bottom: 1px solid rgba(51,65,85,.5);
            color: #475569;
        }
        .admin-table .table tbody tr:last-child td { border-bottom: none; }
        .admin-table .table tbody tr:hover td { background: rgba(79,70,229,.07); }

        .admin-form-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 20px; padding: 36px;
        }
        .form-label { font-weight: 600; font-size: .875rem; color: #94a3b8; margin-bottom: 6px; }
        .form-control, .form-select {
            background: #ffffff;
            border: 1px solid var(--dark-border);
            color: #334155;
            border-radius: 10px;
            padding: 10px 14px;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus, .form-select:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.25);
            color: #0f172a;
        }
        .form-control::placeholder { color: #475569; }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback { font-size: .8rem; }
        .form-text { color: var(--muted); font-size: .78rem; }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-d));
            color: #fff; border: none; border-radius: 10px;
            padding: 10px 24px; font-weight: 600; font-size: .9rem;
            transition: all .2s; box-shadow: 0 4px 14px rgba(79,70,229,.4);
        }
        .btn-primary-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(79,70,229,.55);
            color: #fff;
        }
        .btn-sm-action {
            padding: 5px 12px; border-radius: 8px; font-size: .78rem; font-weight: 600;
        }

        .alert-success-custom {
            background: rgba(16,185,129,.1); border: 1px solid rgba(16,185,129,.3);
            color: #6ee7b7; border-radius: 10px; font-weight: 500;
        }
        .alert-danger-custom {
            background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.3);
            color: #fca5a5; border-radius: 10px; font-weight: 500;
        }

        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 28px;
        }
        .page-header h1 {
            font-size: 1.75rem; font-weight: 800;
            background: linear-gradient(90deg, #0f172a, var(--primary));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        .section-divider {
            display: flex; align-items: center; gap: 14px;
            margin: 36px 0 24px;
        }
        .section-divider h2 {
            font-size: 1.3rem; font-weight: 700; color: #0f172a;
            white-space: nowrap;
        }
        .section-divider .divider-line {
            flex: 1; height: 1px;
            background: linear-gradient(90deg, var(--dark-border), transparent);
        }

        .product-detail-img {
            border-radius: 18px; overflow: hidden;
            border: 1px solid var(--dark-border);
        }
        .product-detail-img img { width: 100%; height: 420px; object-fit: cover; }

        #imagePreviewContainer {
            display: none; margin-top: 12px;
        }
        #imagePreview {
            max-width: 180px; max-height: 180px; object-fit: cover;
            border-radius: 12px; border: 2px solid var(--dark-border);
        }

        .main-footer {
            background: var(--dark-card);
            border-top: 1px solid var(--dark-border);
            text-align: center; padding: 18px;
            color: var(--muted); font-size: .8rem;
        }

        @media (max-width: 992px) {
            .sidebar { display: none; }
            .main-content { padding: 20px 16px; }
        }
    </style>

    @stack('styles')
</head>
<body>

<nav class="main-navbar navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-bag-heart-fill"></i> ShopZone Bangla Puzzle Limited
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-fill me-1"></i> Home
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="page-wrapper">

    @if(isset($categories) && $categories->count())
    <aside class="sidebar">
        <p class="sidebar-title">Browse Categories</p>
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') && !request('categorySlug') ? 'active-cat' : '' }}">
            <i class="bi bi-grid-fill"></i> All Products
        </a>
        <hr style="border-color: var(--dark-border); margin: 10px 0;">
        @foreach($categories as $cat)
        <div class="category-section">
            <a href="{{ route('category.show', $cat->slug) }}"
               class="nav-link {{ isset($category) && $category->id === $cat->id ? 'active-cat' : '' }}">
                <i class="bi bi-tag-fill" style="color: var(--secondary)"></i>
                {{ $cat->name }}
            </a>
            @if($cat->subcategories->count())
            <div class="sub-list">
                @foreach($cat->subcategories as $sub)
                <a href="{{ route('subcategory.show', $sub->slug) }}"
                   class="nav-link {{ isset($subcategory) && $subcategory->id === $sub->id ? 'active-cat' : '' }}"
                   style="font-size:.8rem; padding: 5px 10px;">
                    <i class="bi bi-arrow-return-right" style="color:var(--muted)"></i>
                    {{ $sub->name }}
                </a>
                @endforeach
            </div>
            @endif
        </div>
        @endforeach
    </aside>
    @endif

    <main class="main-content">

        @if(session('success'))
        <div class="alert alert-success-custom alert-dismissible fade show mb-4" role="alert" id="flash-alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger-custom alert-dismissible fade show mb-4" role="alert" id="flash-alert-err">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </main>
</div>

<footer class="main-footer">
    <p>&copy; {{ date('Y') }} <strong>ShopZone Bangla Puzzle Limited</strong>. Built with <i class="bi bi-heart-fill text-danger"></i> using Laravel 10 &amp; Bootstrap 5.</p>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        setTimeout(function () {
            $('#flash-alert, #flash-alert-err').fadeOut('slow', function () {
                $(this).remove();
            });
        }, 4000);
    });
</script>

@stack('scripts')
</body>
</html>
