<?php

namespace App\Http\Controllers;

use App\Enums\Lingkup;
use App\Enums\SaranaDistribusi;
use App\Enums\StatusDokumen;
use App\Models\Distribution;
use App\Models\Document;
use App\Support\DocumentRetensi;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        DocumentRetensi::syncExpired();

        $aktif = Document::query()->where('status', StatusDokumen::Aktif);

        // Daftar dokumen aktif (urutan sama seperti halaman Dokumen)
        $documents = (clone $aktif)
            ->latest('tanggal_rilis')
            ->latest('id')
            ->get()
            ->map(fn (Document $d) => [
                'id' => $d->id,
                'nomor' => $d->nomor,
                'nama' => $d->nama,
                'lingkup' => $d->lingkup?->value,
                'kategori' => $d->kategori?->value,
                'jenis' => $d->jenis?->value,
                'klasifikasi' => $d->klasifikasi,
                'versi' => $d->versi,
                'tanggal' => $d->tanggal_rilis?->format('d/m/Y'),
                'status' => $d->status?->value,
                'retensi' => $d->masa_retensi,
            ]);

        // Daftar distribusi (urutan sama seperti halaman Distribusi)
        $distributions = Distribution::query()
            ->with('document')
            ->latest('tanggal')
            ->latest('id')
            ->get()
            ->map(fn (Distribution $d) => [
                'id' => $d->id,
                'tanggal' => $d->tanggal?->format('d/m/Y'),
                'nama' => $d->document?->nama,
                'kategori' => $d->document?->kategori?->value,
                'jenis' => $d->jenis?->value,
                'pelaksana' => $d->pelaksana,
                'penerima' => $d->penerima,
                'sarana' => $d->sarana?->value,
                'keterangan' => $d->keterangan,
            ]);

        return Inertia::render('Dashboard', [
            'stats' => [
                'documents' => [
                    'total' => (clone $aktif)->count(),
                    'internal' => (clone $aktif)->where('lingkup', Lingkup::Internal)->count(),
                    'eksternal' => (clone $aktif)->where('lingkup', Lingkup::Eksternal)->count(),
                ],
                'distributions' => [
                    'total' => Distribution::query()->count(),
                    'email' => Distribution::query()->where('sarana', SaranaDistribusi::Email)->count(),
                    'kurir' => Distribution::query()->where('sarana', SaranaDistribusi::Kurir)->count(),
                    'penyerahanLangsung' => Distribution::query()
                        ->where('sarana', SaranaDistribusi::PenyerahanLangsung)
                        ->count(),
                ],
            ],
            'documents' => $documents,
            'distributions' => $distributions,
        ]);
    }
}