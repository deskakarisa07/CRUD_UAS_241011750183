<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SI Inventaris') - Sistem Informasi Inventaris Alat Kebersihan Kantor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bs-primary: #003368;
            --bs-secondary: #4CAF50;
            --app-bg: #F8F9FA;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--app-bg);
            color: #1f2937;
        }
        .navbar-brand-app {
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .btn-primary-app {
            background-color: #003368;
            border-color: #003368;
            color: #fff;
        }
        .btn-primary-app:hover {
            background-color: #002550;
            border-color: #002550;
            color: #fff;
        }
        .btn-secondary-app {
            background-color: #4CAF50;
            border-color: #4CAF50;
            color: #fff;
        }
        .btn-secondary-app:hover {
            background-color: #3f9a43;
            border-color: #3f9a43;
            color: #fff;
        }
        .text-primary-app { color: #003368; }
        .bg-primary-app { background-color: #003368; }
        .card-app {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 16px rgba(0, 51, 104, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-app:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 51, 104, 0.14);
        }
        footer {
            background-color: #003368;
            color: #cbd5e1;
        }
        .badge-kondisi {
            padding: 0.5em 0.8em;
            border-radius: 6px;
            font-weight: 500;
        }
    </style>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #003368;">
    <div class="container">
        <a class="navbar-brand navbar-brand-app d-flex align-items-center gap-2" href="{{ route('public.home') }}">
            <i class="bi bi-bucket-fill fs-4"></i> SI Inventaris
        </a>
        <div class="d-flex">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary-app btn-sm px-3 fw-semibold">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                </a>
            @endauth
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="py-4 mt-5">
    <div class="container text-center small">
        &copy; {{ date('Y') }} SI Inventaris &mdash; Sistem Informasi Inventaris Alat Kebersihan Kantor
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
