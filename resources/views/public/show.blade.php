<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $application->name }} | AppSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f8fc;
            color: #202b3c;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid #edf0f5;
        }

        .brand {
            color: #2459d3;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .detail-wrapper {
            max-width: 1050px;
            margin: 55px auto;
        }

        .detail-card {
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 18px;
            overflow: hidden;
        }

        .app-image {
            width: 100%;
            height: 390px;
            object-fit: cover;
            background: #eef2f8;
        }

        .app-content {
            padding: 35px;
        }

        .app-title {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .version {
            display: inline-block;
            background: #edf3ff;
            color: #2459d3;
            padding: 7px 13px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
        }

        .info-box {
            background: #f8f9fc;
            border: 1px solid #edf0f5;
            border-radius: 12px;
            padding: 18px;
            height: 100%;
        }

        .info-label {
            color: #8490a2;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .info-value {
            font-weight: 700;
            font-size: 15px;
        }

        .description {
            color: #667085;
            line-height: 1.9;
            white-space: pre-line;
        }

        .btn-back {
            background: #2459d3;
            color: white;
            border-radius: 9px;
            padding: 11px 20px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #1948b5;
            color: white;
        }

        footer {
            border-top: 1px solid #edf0f5;
            background: white;
            color: #8490a2;
        }

        @media (max-width: 768px) {
            .detail-wrapper {
                margin: 25px 15px;
            }

            .app-image {
                height: 260px;
            }

            .app-content {
                padding: 23px;
            }

            .app-title {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg py-3">
    <div class="container">
        <a href="{{ route('home') }}" class="text-decoration-none brand">AppSpace.</a>

        <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm px-3">
            Kembali ke Beranda
        </a>
    </div>
</nav>

<main class="detail-wrapper">
    <div class="mb-4">
        <a href="{{ route('home') }}" class="text-decoration-none text-secondary">
            ← Katalog Aplikasi
        </a>
    </div>

    <div class="detail-card">
        @if($application->image)
            <img
                src="{{ asset('storage/' . $application->image) }}"
                alt="{{ $application->name }}"
                class="app-image"
            >
        @else
            <div class="app-image d-flex align-items-center justify-content-center">
                <span class="text-secondary">Gambar belum tersedia</span>
            </div>
        @endif

        <div class="app-content">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <span class="version">Versi {{ $application->version }}</span>
                <span class="text-secondary small">Informasi aplikasi</span>
            </div>

            <h1 class="app-title mb-2">{{ $application->name }}</h1>

            <p class="text-secondary mb-4">
                Dikembangkan oleh <strong>{{ $application->developer }}</strong>
            </p>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">Informasi Aplikasi</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Nama Aplikasi</div>
                        <div class="info-value">{{ $application->name }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Developer</div>
                        <div class="info-value">{{ $application->developer }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Versi</div>
                        <div class="info-value">{{ $application->version }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Platform</div>
                        <div class="info-value">Mobile Application</div>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Deskripsi Aplikasi</h5>

            <p class="description mb-4">
                {{ $application->description }}
            </p>

            <a href="{{ route('home') }}" class="btn-back">
                ← Kembali ke Katalog
            </a>
        </div>
    </div>
</main>

<footer class="py-4 mt-5">
    <div class="container text-center small">
        © {{ date('Y') }} AppSpace. Direktori Informasi Aplikasi Mobile.
    </div>
</footer>

</body>
</html>
