<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aplikasi | AppSpace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f7fb; color: #263247; font-family: Arial, sans-serif; }
        .form-card {
            max-width: 850px;
            margin: 45px auto;
            background: white;
            border: 1px solid #e8edf4;
            border-radius: 14px;
            padding: 32px;
        }
        .form-control { padding: 11px; border-radius: 8px; }
        .btn-primary { background: #2459d3; border-color: #2459d3; }
        .preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="form-card">

        <a href="{{ route('admin.applications.index') }}"
           class="text-decoration-none text-secondary small">
            ← Kembali ke daftar aplikasi
        </a>

        <h3 class="fw-bold mt-3">Edit Aplikasi</h3>
        <p class="text-secondary mb-4">
            Perbarui informasi aplikasi yang sudah terdaftar.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.applications.update', $application->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Aplikasi</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name', $application->name) }}"
                           maxlength="150" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Developer</label>
                    <input type="text" name="developer"
                           class="form-control"
                           value="{{ old('developer', $application->developer) }}"
                           maxlength="150" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Versi Aplikasi</label>
                    <input type="text" name="version"
                           class="form-control"
                           value="{{ old('version', $application->version) }}"
                           maxlength="50" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ganti Gambar</label>
                    <input type="file" name="image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-secondary">Kosongkan jika tidak ingin mengganti gambar.</small>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label><br>

                    @if($application->image)
                        <img src="{{ asset('storage/' . $application->image) }}"
                             class="preview" alt="Gambar aplikasi">
                    @else
                        <span class="text-secondary">Belum ada gambar.</span>
                    @endif
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description"
                              class="form-control"
                              rows="5"
                              required>{{ old('description', $application->description) }}</textarea>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.applications.index') }}"
                   class="btn btn-light border px-4">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>
