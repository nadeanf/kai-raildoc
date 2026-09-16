<?php

namespace App\Support;

use App\Enums\KategoriDokumen;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;

class DistributionPdfExporter
{
    public function download(Collection $distributions): Response
    {
        $pdf = Pdf::loadView('pdf.daftar-distribusi', [
            'distributions' => $distributions,
            'badge' => KategoriDokumen::Umum,
            'nomorFormulir' => config('smd.form.distribusi'),
            'company' => config('smd.company'),
            'unit' => config('smd.unit'),
            'formTanggal' => config('smd.form.tanggal'),
            'formVersi' => config('smd.form.versi'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('formulir-daftar-distribusi-dokumen.pdf');
    }
}
