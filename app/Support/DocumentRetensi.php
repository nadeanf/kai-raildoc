<?php

namespace App\Support;

use App\Enums\StatusDokumen;
use App\Models\Document;
use Illuminate\Support\Carbon;

class DocumentRetensi
{
    /**
     * Mark active documents as inactive when retention end date has passed.
     */
    public static function syncExpired(): int
    {
        return Document::query()
            ->where('status', StatusDokumen::Aktif)
            ->whereNotNull('tanggal_akhir_retensi')
            ->whereDate('tanggal_akhir_retensi', '<', Carbon::today())
            ->update(['status' => StatusDokumen::TidakAktif]);
    }

    /**
     * Reactivate an inactive document and renew retention from today.
     */
    public static function restore(Document $document): Document
    {
        $tanggalAkhir = MasaRetensi::endDate(Carbon::today(), $document->masa_retensi)
            ?? Carbon::today()->addYear()->toDateString();

        $document->update([
            'status' => StatusDokumen::Aktif,
            'tanggal_akhir_retensi' => $tanggalAkhir,
        ]);

        return $document->refresh();
    }

    /**
     * Move document to inactive list (Pulihkan).
     */
    public static function deactivate(Document $document): Document
    {
        $document->update([
            'status' => StatusDokumen::TidakAktif,
        ]);

        return $document->refresh();
    }
}
