<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Aplikasi | AppSpace</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { font-family: Arial, sans-serif; }

        body {
            background: #f5f7fb;
            color: #263247;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            background: #fff;
            border-right: 1px solid #e8edf4;
            padding: 28px 20px;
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
        }

        .nav-link.active, .nav-link:hover {
            background: #edf3ff;
            color: #2459d3;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar, .content-card {
            background: white;
            border: 1px solid #e8edf4;
            border-radius: 12px;
        }

        .topbar { padding: 17px 22px; }
        .content-card { padding: 25px; }

        .app-image {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #eee;
        }

        .btn-primary {
            background: #2459d3;
            border-color: #2459d3;
        }

        .table th {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .table td { vertical-align: middle; }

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
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            Dashboard
        </a>

        <a href="{{ route('admin.applications.index') }}" class="nav-link active">
            Data Aplikasi
        </a>
    </nav>

    <div class="mt-5 pt-4 border-top">
        <small class="text-secondary">ADMINISTRATOR</small>
        <div class="fw-semibold mt-2">{{ Auth::user()->name }}</div>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button class="btn btn-outline-danger btn-sm w-100">
                Keluar
            </button>
        </form>
    </div>
</aside>

<main class="main">

    <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Data Aplikasi</h5>
            <small class="text-secondary">Kelola direktori aplikasi mobile AppSpace.</small>
        </div>

        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            Administrator
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Aplikasi Mobile</h5>
                <p class="text-secondary small mb-0">
                    Informasi seluruh aplikasi yang terdaftar.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.reports.applications') }}"
                class="btn btn-outline-danger px-3">
                    <i class="bi bi-file-earmark-pdf"></i>
                        Ekspor PDF
                </a>

          <a href="{{ route('admin.applications.create') }}"
            class="btn btn-primary px-3">
            + Tambah Aplikasi
    </a>
       </div>
        </div>

        <div class="table-responsive">
            <table id="applicationTable" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Nama Aplikasi</th>
                        <th>Developer</th>
                        <th>Versi</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($applications as $application)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($application->image)
                                    <img
                                        src="{{ asset('storage/' . $application->image) }}"
                                        class="app-image"
                                        alt="{{ $application->name }}">
                                @else
                                    <span class="text-secondary small">Tidak ada</span>
                                @endif
                            </td>

                            <td class="fw-semibold">
                                {{ $application->name }}
                            </td>

                            <td>{{ $application->developer }}</td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $application->version }}
                                </span>
                            </td>

                            <td style="min-width:180px; max-width:250px;">
                                {{ Str::limit($application->description, 65) }}
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.applications.edit', $application->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.applications.destroy', $application->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus aplikasi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->isEmpty())
            <div class="text-center py-4 text-secondary">
                Belum ada data aplikasi. Silakan tambahkan aplikasi pertama.
            </div>
        @endif

    </div>

    <div class="text-center mt-4 text-secondary small">
        AppSpace · Mobile Application Directory
    </div>

</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

<script>
    new DataTable('#applicationTable', {
        pageLength: 10,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Belum ada data",
            zeroRecords: "Data tidak ditemukan",
            emptyTable: "Belum ada data aplikasi",
            paginate: {
                previous: "Sebelumnya",
                next: "Selanjutnya"
            }
        }
    });
</script>

</body>
</html>
