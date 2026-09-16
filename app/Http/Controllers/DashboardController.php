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
        ]);
    }
}
