<?php

namespace App\Support;

use App\Enums\KategoriDokumen;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;

class DistributionPdfExporter
{
    public function download(Collection $distributions, ?string $kategori = null): Response
    {
        $badge = KategoriDokumen::tryFrom((string) $kategori) ?? KategoriDokumen::Umum;
        $nomorFormulir = config(
            'smd.form.distribusi.'.$badge->value,
            config('smd.form.dokumen.'.$badge->value)
        );

        $pdf = Pdf::loadView('pdf.daftar-distribusi', [
            'distributions' => $distributions,
            'badge' => $badge,
            'nomorFormulir' => $nomorFormulir,
            'company' => config('smd.company'),
            'unit' => config('smd.unit'),
            'formTanggal' => config('smd.form.tanggal'),
            'formVersi' => config('smd.form.versi'),
            'noRef' => DocumentReference::generate(customSequence: max(1, $distributions->count())),
            'tanggalCetak' => now()->translatedFormat('d F Y'),
            'businessArea' => DocumentReference::businessArea(),
        ])->setPaper('a4', 'landscape');

        $suffix = strtolower($badge->value);

        return $pdf->download("formulir-daftar-distribusi-dokumen-{$suffix}.pdf");
    }
}
