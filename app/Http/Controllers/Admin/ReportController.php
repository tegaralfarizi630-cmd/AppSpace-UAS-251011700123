<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function applications()
    {
        $applications = Application::orderBy('id')->get();

        $pdf = Pdf::loadView('admin.reports.applications', [
            'applications' => $applications,
            'total' => $applications->count(),
            'tanggal' => now()->translatedFormat('d F Y'),
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-aplikasi-appspace.pdf');
    }
}
