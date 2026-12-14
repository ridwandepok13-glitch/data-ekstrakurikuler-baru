<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function kegiatan()
    {
        $kegiatans = Kegiatan::orderBy('nama_kegiatan')->get();

        $pdf = Pdf::loadView('admin.laporan.kegiatan', compact('kegiatans'));

        return $pdf->download('laporan-kegiatan-ekstrakurikuler.pdf');
    }
}