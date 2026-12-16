<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Aplikasi - AppSpace</title>
    <style>
        @page {
            margin: 35px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #263445;
            font-size: 10px;
        }

        .header {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #1d4ed8;
            letter-spacing: 1px;
        }

        .subtitle {
            color: #64748b;
            font-size: 10px;
            margin-top: 5px;
        }

        .report-title {
            text-align: center;
            margin: 22px 0;
        }

        .report-title h2 {
            font-size: 16px;
            margin-bottom: 6px;
            color: #1e293b;
        }

        .report-title p {
            color: #64748b;
            margin: 0;
        }

        .info {
            margin-bottom: 14px;
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #eaf1ff;
            color: #1e3a8a;
            padding: 9px 6px;
            border: 1px solid #d6deeb;
            text-align: left;
        }

        td {
            padding: 8px 6px;
            border: 1px solid #d6deeb;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .number {
            text-align: center;
            width: 30px;
        }

        .description {
            width: 30%;
        }

        .total {
            margin-top: 15px;
            text-align: right;
            font-weight: bold;
            color: #1e3a8a;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #d6deeb;
            text-align: center;
            color: #64748b;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="brand">AppSpace</div>
        <div class="subtitle">Mobile Application Directory</div>
    </div>

    <div class="report-title">
        <h2>LAPORAN DATA APLIKASI MOBILE</h2>
        <p>Daftar aplikasi yang terdaftar pada sistem AppSpace</p>
    </div>

    <div class="info">
        Tanggal laporan: {{ $tanggal }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="number">No.</th>
                <th>ID Aplikasi</th>
                <th>Nama Aplikasi</th>
                <th>Developer</th>
                <th>Versi</th>
                <th class="description">Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($applications as $application)
                <tr>
                    <td class="number">{{ $loop->iteration }}</td>
                    <td>{{ $application->id }}</td>
                    <td>{{ $application->name }}</td>
                    <td>{{ $application->developer }}</td>
                    <td>{{ $application->version }}</td>
                    <td>{{ $application->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Belum ada data aplikasi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total aplikasi: {{ $total }}
    </div>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh sistem AppSpace.
    </div>

</body>
</html>
