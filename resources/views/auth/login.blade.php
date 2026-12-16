<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | AppSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f4f7fc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 590px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(30, 55, 100, .09);
            border: 1px solid #e9edf5;
        }

        .brand-panel {
            background: linear-gradient(145deg, #1748ad, #2864df);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -150px;
            top: -100px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 270px;
            height: 270px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            left: -130px;
            bottom: -100px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 1;
        }

        .brand-name {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-label {
            display: inline-block;
            padding: 8px 13px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.3px;
            margin-bottom: 25px;
        }

        .brand-heading {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -1px;
            margin-bottom: 18px;
        }

        .brand-description {
            color: rgba(255,255,255,.78);
            line-height: 1.8;
            font-size: 14px;
            max-width: 360px;
        }

        .feature-list {
            margin-top: 38px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 20px;
            font-size: 14px;
            color: rgba(255,255,255,.92);
        }

        .feature-number {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            border-radius: 9px;
            background: rgba(255,255,255,.15);
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        .brand-footer {
            color: rgba(255,255,255,.65);
            font-size: 12px;
        }

        .form-panel {
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            font-size: 29px;
            font-weight: 800;
            color: #202b3c;
            letter-spacing: -.8px;
        }

        .form-subtitle {
            color: #8490a2;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-label {
            color: #344054;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control {
            padding: 13px 15px;
            border: 1px solid #e0e6ef;
            border-radius: 9px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #2864df;
            box-shadow: 0 0 0 3px rgba(40,100,223,.10);
        }

        .btn-login {
            background: #2459d3;
            color: white;
            padding: 13px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            border: none;
            transition: .2s;
        }

        .btn-login:hover {
            background: #1948b5;
            color: white;
            transform: translateY(-1px);
        }

        .form-footer {
            color: #98a2b3;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .brand-panel {
                padding: 30px;
                min-height: 300px;
            }

            .brand-heading {
                font-size: 27px;
            }

            .feature-list {
                display: none;
            }

            .brand-footer {
                margin-top: 30px;
            }

            .form-panel {
                padding: 35px 28px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <section class="brand-panel">
        <div class="brand-content">

            <div class="brand-name mb-5">
                AppSpace<span style="color:#bcd2ff;">.</span>
            </div>

            <div class="brand-label">
                MOBILE APPLICATION DIRECTORY
            </div>

            <h1 class="brand-heading">
                Kelola informasi aplikasi dalam satu tempat.
            </h1>

            <p class="brand-description">
                Selamat datang di panel administrator AppSpace.
                Kelola koleksi aplikasi mobile dengan lebih mudah,
                teratur, dan efisien.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-number">01</div>
                    Pengelolaan data aplikasi
                </div>

                <div class="feature-item">
                    <div class="feature-number">02</div>
                    Informasi developer dan versi
                </div>

                <div class="feature-item">
                    <div class="feature-number">03</div>
                    Laporan data dalam format PDF
                </div>
            </div>

        </div>

        <div class="brand-footer">
            © {{ date('Y') }} AppSpace. All rights reserved.
        </div>
    </section>

    <section class="form-panel">

        <div class="mb-4">
            <div class="text-primary fw-bold small mb-2">
                ADMINISTRATOR ACCESS
            </div>

            <h2 class="form-heading mb-2">
                Selamat datang!
            </h2>

            <p class="form-subtitle mb-0">
                Silakan masuk menggunakan akun administrator
                untuk melanjutkan ke dashboard.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-login w-100">
                Masuk ke Dashboard →
            </button>
        </form>

        <div class="text-center mt-4">
            <span class="form-footer">
                AppSpace · Mobile Application Directory
            </span>
        </div>

    </section>

</div>

</body>
</html>
