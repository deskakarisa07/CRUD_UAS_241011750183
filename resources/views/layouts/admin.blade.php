<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SI Inventaris</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8F9FA;
            overflow-x: hidden;
        }
        .wrapper { display: flex; align-items: stretch; min-height: 100vh; }
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: #003368;
            color: #fff;
            min-height: 100vh;
            transition: all 0.3s;
        }
        #sidebar .sidebar-header {
            padding: 22px 20px;
            background: #00284f;
            font-size: 1.1rem;
            font-weight: 700;
        }
        #sidebar ul.components { padding: 15px 0; }
        #sidebar ul li a {
            padding: 12px 22px;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #c7d6e8;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        #sidebar ul li a:hover { color: #fff; background: rgba(255,255,255,0.06); }
        #sidebar ul li.active > a {
            color: #fff;
            background: rgba(76, 175, 80, 0.18);
            border-left-color: #4CAF50;
            font-weight: 600;
        }
        #sidebar .btn-sidebar-logout {
            width: 100%;
            text-align: left;
            padding: 12px 22px;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #c7d6e8;
            background: none;
            border: none;
            border-left: 3px solid transparent;
            border-radius: 0;
        }
        #sidebar .btn-sidebar-logout:hover { color: #fff; background: rgba(255,255,255,0.06); }
        #content { width: 100%; min-height: 100vh; background-color: #F8F9FA; }
        .top-navbar {
            background: #ffffff;
            padding: 15px 30px;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .main-body-content { padding: 30px; }
        .card-app {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 16px rgba(0, 51, 104, 0.08);
        }
        .card-header-custom {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 1.25rem 1.5rem;
        }
        .table thead {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
        }
        .badge-kondisi { padding: 0.5em 0.8em; border-radius: 6px; font-weight: 500; }
        .btn-primary-app { background-color: #003368; border-color: #003368; color: #fff; }
        .btn-primary-app:hover { background-color: #002550; border-color: #002550; color: #fff; }
        .btn-secondary-app { background-color: #4CAF50; border-color: #4CAF50; color: #fff; }
        .btn-secondary-app:hover { background-color: #3f9a43; border-color: #3f9a43; color: #fff; }
        .stat-card { border-radius: 1rem; border: none; color: #fff; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
    </style>

    @stack('styles')
</head>
<body>

<div class="wrapper">
    <nav id="sidebar">
        <div class="sidebar-header d-flex align-items-center gap-2">
            <i class="bi bi-bucket-fill fs-4"></i>
            <span class="text-uppercase">SI Inventaris</span>
        </div>
        <ul class="list-unstyled components">
            <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.alat-kebersihan.*') ? 'active' : '' }}">
                <a href="{{ route('admin.alat-kebersihan.index') }}">
                    <i class="bi bi-box-seam"></i> Data Alat
                </a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sidebar-logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <div id="content">
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold text-primary-app" style="color:#003368;">@yield('page-title', 'Dashboard')</h5>
            <div class="dropdown">
                <button class="btn btn-light btn-sm border dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-1" style="color:#003368;"></i> <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="px-3">
                            @csrf
                            <button type="submit" class="btn btn-link text-danger p-0 text-decoration-none">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <div class="main-body-content">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: @json(session('success')),
        confirmButtonColor: '#003368',
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: @json(session('error')),
        confirmButtonColor: '#003368',
    });
</script>
@endif

@stack('scripts')
</body>
</html>
