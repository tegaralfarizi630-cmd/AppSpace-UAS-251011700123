<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AppSpace - Direktori Aplikasi Mobile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'DM Sans', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #fff;
            color: #263247;
        }

        .navbar {
            background: rgba(255,255,255,.97);
            border-bottom: 1px solid #edf0f5;
            padding: 17px 0;
        }

        .brand {
            color: #2459d3;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
            text-decoration: none;
        }

        .nav-link {
            color: #596579;
            font-weight: 600;
            margin-left: 17px;
            font-size: 14px;
        }

        .nav-link:hover {
            color: #2459d3;
        }

        .btn-appspace {
            background: #2459d3;
            color: #fff;
            border: 1px solid #2459d3;
            border-radius: 8px;
            padding: 11px 20px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: .2s;
        }

        .btn-appspace:hover {
            background: #1948b5;
            color: #fff;
            border-color: #1948b5;
        }

        .hero {
            background: #f5f8ff;
            padding: 85px 0;
            overflow: hidden;
        }

        .hero-label {
            display: inline-block;
            color: #2459d3;
            background: #e8efff;
            padding: 7px 12px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 54px);
            font-weight: 800;
            line-height: 1.17;
            letter-spacing: -2px;
            margin: 22px 0 18px;
            max-width: 680px;
        }

        .hero h1 span {
            color: #2459d3;
        }

        .hero-description {
            color: #68758a;
            line-height: 1.9;
            font-size: 15px;
            max-width: 560px;
        }

        .hero-panel {
            background: #fff;
            border: 1px solid #e7edf7;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 15px 40px rgba(35, 65, 120, .07);
        }

        .panel-icon {
            width: 55px;
            height: 55px;
            border-radius: 13px;
            background: #edf3ff;
            color: #2459d3;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            font-weight: 700;
        }

        .panel-item {
            padding: 16px 0;
            border-bottom: 1px solid #edf0f5;
        }

        .panel-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .panel-item strong {
            display: block;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .panel-item small {
            color: #8490a2;
            font-size: 12px;
        }

        .section-area {
            padding: 75px 0;
        }

        .section-label {
            color: #2459d3;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .section-title {
            font-size: 31px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #263247;
        }

        .section-desc {
            color: #7a879a;
            font-size: 14px;
            line-height: 1.8;
        }

        .catalog-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .search-box {
            width: 100%;
            max-width: 330px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            border: 1px solid #e2e8f0;
            background: #fff;
            border-radius: 8px;
            padding: 12px 15px 12px 42px;
            font-size: 13px;
            outline: none;
        }

        .search-box input:focus {
            border-color: #2459d3;
            box-shadow: 0 0 0 3px rgba(36,89,211,.08);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 10px;
            color: #8995a7;
            font-size: 17px;
        }

        .application-card {
            height: 100%;
            background: #fff;
            border: 1px solid #e8edf4;
            border-radius: 12px;
            overflow: hidden;
            transition: .22s ease;
        }

        .application-card:hover {
            transform: translateY(-5px);
            border-color: #d5e1f8;
            box-shadow: 0 13px 28px rgba(30, 50, 90, .08);
        }

        .application-image {
            width: 100%;
            height: 195px;
            object-fit: cover;
            background: #f1f4f9;
            display: block;
        }

        .no-image {
            height: 195px;
            background: #f1f5fb;
            color: #8793a6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .application-body {
            padding: 21px;
        }

        .developer {
            color: #8792a3;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .application-name {
            color: #263247;
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .application-description {
            color: #788599;
            font-size: 13px;
            line-height: 1.8;
            min-height: 69px;
        }

        .version {
            background: #edf3ff;
            color: #2459d3;
            font-size: 11px;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 5px;
        }

        .detail-link {
            color: #2459d3;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .detail-link:hover {
            color: #1948b5;
        }

        .empty-state {
            background: #f8fafc;
            border: 1px dashed #d6deea;
            border-radius: 12px;
            padding: 55px 20px;
        }

        .about-section {
            background: #f7f9fc;
        }

        .about-box {
            background: #fff;
            border: 1px solid #e8edf4;
            border-radius: 13px;
            padding: 30px;
            height: 100%;
        }

        .about-number {
            font-size: 28px;
            font-weight: 800;
            color: #2459d3;
        }

        footer {
            background: #17243a;
            color: #c2cada;
            padding: 38px 0;
        }

        footer .footer-brand {
            color: #fff;
            font-size: 23px;
            font-weight: 800;
        }

        footer p {
            color: #aab5c6;
            font-size: 13px;
        }

        .no-search-result {
            display: none;
            text-align: center;
            padding: 35px;
            background: #f8fafc;
            border-radius: 10px;
            color: #758196;
        }

        @media(max-width: 768px) {
            .hero {
                padding: 60px 0;
            }

            .hero h1 {
                letter-spacing: -1px;
            }

            .section-area {
                padding: 55px 0;
            }

            .section-title {
                font-size: 26px;
            }

            .search-box {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="brand" href="{{ route('home') }}">
            AppSpace.
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <div class="navbar-nav ms-auto align-items-lg-center">

                <a class="nav-link" href="{{ route('home') }}">
                    Beranda
                </a>

                <a class="nav-link" href="#aplikasi">
                    Katalog Aplikasi
                </a>

                <a class="nav-link" href="#tentang">
                    Tentang
                </a>

                <a href="{{ route('login') }}"
                   class="btn-appspace ms-lg-3 mt-3 mt-lg-0">
                    Admin Login
                </a>

            </div>
        </div>

    </div>
</nav>


<!-- HERO -->
<section class="hero">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-7">

                <span class="hero-label">
                    MOBILE APPLICATION DIRECTORY
                </span>

                <h1>
                    Temukan aplikasi yang tepat untuk
                    <span>kebutuhanmu.</span>
                </h1>

                <p class="hero-description">
                    Jelajahi berbagai aplikasi mobile dalam satu tempat.
                    Temukan informasi nama aplikasi, pengembang, versi,
                    gambar, serta deskripsi untuk membantu kamu mengenal
                    setiap aplikasi dengan lebih mudah.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <a href="#aplikasi" class="btn-appspace">
                        Jelajahi Katalog
                    </a>

                    <a href="#tentang"
                       class="btn btn-outline-secondary px-4 py-2"
                       style="border-radius:8px;">
                        Tentang AppSpace
                    </a>

                </div>

                <div class="d-flex gap-4 mt-5 flex-wrap">

                    <div>
                        <div class="fw-bold fs-4">
                            {{ $applications->count() }}
                        </div>
                        <small class="text-secondary">
                            Aplikasi terdaftar
                        </small>
                    </div>

                    <div>
                        <div class="fw-bold fs-4">
                            Mudah
                        </div>
                        <small class="text-secondary">
                            Akses informasi
                        </small>
                    </div>

                    <div>
                        <div class="fw-bold fs-4">
                            Terpusat
                        </div>
                        <small class="text-secondary">
                            Satu direktori
                        </small>
                    </div>

                </div>

            </div>

            <div class="col-lg-5">

                <div class="hero-panel">

                    <div class="panel-icon mb-3">
                        ◈
                    </div>

                    <h5 class="fw-bold mb-1">
                        Jelajahi AppSpace
                    </h5>

                    <p class="text-secondary small mb-3">
                        Informasi aplikasi dalam satu direktori.
                    </p>

                    <div class="panel-item">
                        <strong>01. Informasi Aplikasi</strong>
                        <small>Kenali nama dan deskripsi aplikasi.</small>
                    </div>

                    <div class="panel-item">
                        <strong>02. Informasi Developer</strong>
                        <small>Lihat pengembang setiap aplikasi.</small>
                    </div>

                    <div class="panel-item">
                        <strong>03. Detail Versi</strong>
                        <small>Temukan informasi versi aplikasi.</small>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>


<!-- KATALOG APLIKASI -->
<section class="section-area" id="aplikasi">

    <div class="container">

        <div class="catalog-toolbar">

            <div>
                <span class="section-label">KOLEKSI APLIKASI</span>

                <h2 class="section-title mt-2 mb-2">
                    Katalog Aplikasi
                </h2>

                <p class="section-desc mb-0">
                    Temukan informasi aplikasi mobile yang tersedia.
                </p>
            </div>

            @if($applications->count() > 0)
                <div class="search-box">
                    <span class="search-icon">⌕</span>
                    <input type="text"
                           id="searchApplication"
                           placeholder="Cari nama aplikasi atau developer...">
                </div>
            @endif

        </div>

        @if($applications->count() > 0)

            <div class="row g-4" id="applicationList">

                @foreach($applications as $application)

                    <div class="col-md-6 col-lg-4 application-item">

                        <div class="application-card">

                            @if($application->image)

                                <img
                                    src="{{ asset('storage/' . $application->image) }}"
                                    class="application-image"
                                    alt="{{ $application->name }}"
                                    loading="lazy">

                            @else

                                <div class="no-image">
                                    Gambar belum tersedia
                                </div>

                            @endif

                            <div class="application-body">

                                <div class="developer">
                                    Developer: {{ $application->developer }}
                                </div>

                                <h5 class="application-name">
                                    {{ $application->name }}
                                </h5>

                                <p class="application-description">
                                    {{ Str::limit($application->description, 110) }}
                                </p>

                                <div class="d-flex justify-content-between align-items-center mt-3">

                                    <span class="version">
                                        Versi {{ $application->version }}
                                    </span>

                                    <a href="{{ route('public.applications.show', $application->id) }}"
                                       class="detail-link">
                                        Lihat Detail →
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="no-search-result mt-4" id="noSearchResult">
                <h6 class="fw-bold">Aplikasi tidak ditemukan</h6>
                <p class="mb-0 small">
                    Coba gunakan kata kunci pencarian yang berbeda.
                </p>
            </div>

        @else

            <div class="empty-state text-center">

                <h5 class="fw-bold">
                    Belum Ada Aplikasi
                </h5>

                <p class="text-secondary mb-0">
                    Koleksi aplikasi akan ditampilkan di sini
                    setelah administrator menambahkan data.
                </p>

            </div>

        @endif

    </div>

</section>


<!-- TENTANG -->
<section class="section-area about-section" id="tentang">

    <div class="container">

        <div class="row align-items-center g-4">

            <div class="col-lg-5">

                <span class="section-label">TENTANG KAMI</span>

                <h2 class="section-title mt-3 mb-3">
                    Mengenal AppSpace
                </h2>

                <p class="section-desc">
                    AppSpace merupakan platform direktori aplikasi mobile
                    yang dikembangkan untuk menyajikan informasi aplikasi
                    secara terstruktur dan mudah diakses.
                </p>

                <p class="section-desc">
                    Melalui platform ini, pengguna dapat melihat informasi
                    aplikasi mulai dari nama, pengembang, versi, gambar,
                    hingga deskripsi aplikasi dalam satu tempat.
                </p>

            </div>

            <div class="col-lg-7">

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="about-box">

                            <div class="about-number mb-2">01</div>

                            <h6 class="fw-bold">
                                Informasi Terstruktur
                            </h6>

                            <p class="text-secondary small mb-0">
                                Data aplikasi disajikan secara rapi
                                agar mudah dipahami pengunjung.
                            </p>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="about-box">

                            <div class="about-number mb-2">02</div>

                            <h6 class="fw-bold">
                                Mudah Diakses
                            </h6>

                            <p class="text-secondary small mb-0">
                                Pengunjung dapat menjelajahi katalog
                                tanpa harus melakukan login.
                            </p>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="about-box">

                            <div class="about-number mb-2">03</div>

                            <h6 class="fw-bold">
                                Informasi Developer
                            </h6>

                            <p class="text-secondary small mb-0">
                                Setiap aplikasi dilengkapi informasi
                                pengembang dan versi.
                            </p>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="about-box">

                            <div class="about-number mb-2">04</div>

                            <h6 class="fw-bold">
                                Pengelolaan Data
                            </h6>

                            <p class="text-secondary small mb-0">
                                Administrator dapat mengelola data
                                aplikasi melalui halaman khusus.
                            </p>

                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- FOOTER -->
<footer>

    <div class="container">

        <div class="row align-items-center g-3">

            <div class="col-md-6">

                <div class="footer-brand">
                    AppSpace.
                </div>

                <p class="mb-0 mt-2">
                    Mobile Application Directory
                </p>

            </div>

            <div class="col-md-6 text-md-end">

                <p class="mb-0">
                    © {{ date('Y') }} AppSpace.
                    All rights reserved.
                </p>

            </div>

        </div>

    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const searchInput = document.getElementById('searchApplication');
    const applicationItems = document.querySelectorAll('.application-item');
    const noSearchResult = document.getElementById('noSearchResult');

    if (searchInput) {
        searchInput.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            applicationItems.forEach(function (item) {

                const content = item.textContent.toLowerCase();
                const match = content.includes(keyword);

                item.style.display = match ? '' : 'none';

                if (match) {
                    visibleCount++;
                }

            });

            if (noSearchResult) {
                noSearchResult.style.display =
                    visibleCount === 0 ? 'block' : 'none';
            }

        });
    }
</script>

</body>
</html>
