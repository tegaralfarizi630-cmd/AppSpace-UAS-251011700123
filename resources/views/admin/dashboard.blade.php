<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | AppSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #263247;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            border-right: 1px solid #e8edf4;
            padding: 28px 20px;
            z-index: 100;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: #2459d3;
            margin-bottom: 45px;
        }

        .nav-link {
            color: #667085;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 7px;
            display: block;
            text-decoration: none;
            transition: 0.2s;
        }

        .nav-link.active,
        .nav-link:hover {
            background: #edf3ff;
            color: #2459d3;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar,
        .stat-card,
        .content-card {
            background: #fff;
            border: 1px solid #e8edf4;
            border-radius: 12px;
        }

        .topbar {
            padding: 17px 22px;
        }

        .stat-card {
            padding: 23px;
            height: 100%;
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-number {
            font-size: 30px;
            font-weight: 800;
            color: #263247;
        }

        .content-card {
            padding: 25px;
        }

        .btn-primary {
            background: #2459d3;
            border-color: #2459d3;
        }

        .btn-primary:hover {
            background: #1948b5;
            border-color: #1948b5;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">AppSpace.</div>

    <small class="text-secondary fw-bold">MENU UTAMA</small>

    <nav class="mt-3">

        <a href="{{ route('admin.dashboard') }}"
           class="nav-link active">
            Dashboard
        </a>

        <a href="{{ route('admin.applications.index') }}"
           class="nav-link">
            Data Aplikasi
        </a>

        <a href="{{ route('admin.reports.applications') }}"
           class="nav-link">
            Laporan
        </a>

    </nav>

    <div class="mt-5 pt-4 border-top">

        <small class="text-secondary">ADMINISTRATOR</small>

        <div class="fw-semibold mt-2">
            {{ Auth::user()->name }}
        </div>

        <form action="{{ route('logout') }}"
              method="POST"
              class="mt-3">
            @csrf

            <button type="submit"
                    class="btn btn-outline-danger btn-sm w-100">
                Keluar
            </button>
        </form>

    </div>

</aside>

<main class="main">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center mb-4">

        <div>
            <h5 class="fw-bold mb-1">Dashboard</h5>
            <small class="text-secondary">
                Ringkasan pengelolaan AppSpace
            </small>
        </div>

        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            Administrator
        </span>

    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <!-- SAMBUTAN -->
    <div class="mb-4">

        <h4 class="fw-bold">
            Selamat datang, {{ Auth::user()->name }}!
        </h4>

        <p class="text-secondary">
            Berikut informasi pengelolaan direktori aplikasi mobile.
        </p>

    </div>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <!-- TOTAL APLIKASI -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">

                <div class="text-secondary mb-2">
                    Total Aplikasi
                </div>

                <div class="stat-number">
                    {{ $totalApplications }}
                </div>

                <small class="text-secondary">
                    Aplikasi terdaftar
                </small>

            </div>
        </div>

        <!-- STATUS SISTEM -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">

                <div class="text-secondary mb-2">
                    Status Sistem
                </div>

                <div class="stat-number text-success fs-4">
                    Aktif
                </div>

                <small class="text-secondary">
                    Sistem berjalan normal
                </small>

            </div>
        </div>

        <!-- TOTAL PENGGUNA -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">

                <div class="text-secondary mb-2">
                    Pengguna Terdaftar
                </div>

                <div class="stat-number">
                    {{ $totalUsers }}
                </div>

                <small class="text-secondary">
                    Pengguna dalam sistem
                </small>

            </div>
        </div>

        <!-- TOTAL ADMIN -->
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">

                <div class="text-secondary mb-2">
                    Total Admin
                </div>

                <div class="stat-number">
                    {{ $totalAdmins }}
                </div>

                <small class="text-secondary">
                    Administrator terdaftar
                </small>

            </div>
        </div>

    </div>

    <!-- PENGELOLAAN APLIKASI -->
    <div class="content-card">

        <h5 class="fw-bold mb-2">
            Pengelolaan Aplikasi
        </h5>

        <p class="text-secondary mb-4">
            Kelola informasi aplikasi mobile yang akan ditampilkan
            pada halaman katalog publik AppSpace.
        </p>

        <a href="{{ route('admin.applications.index') }}"
           class="btn btn-primary px-4">
            Buka Data Aplikasi
        </a>

    </div>

    <!-- FOOTER -->
    <div class="text-center mt-4 text-secondary small">
        AppSpace · Mobile Application Directory
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
