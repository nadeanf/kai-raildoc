<?php

namespace App\Support;

use App\Enums\StatusDokumen;
use App\Models\Document;
use Illuminate\Support\Carbon;

class DocumentRetensi
{
    public static function syncExpired(): int
    {
        self::reconcileSoftDeleted();

        return Document::query()
            ->where('status', StatusDokumen::Aktif)
            ->whereNotNull('tanggal_akhir_retensi')
            ->where('tanggal_akhir_retensi', '<', Carbon::now())
            ->update(['status' => StatusDokumen::TidakAktif]);
    }

    public static function reconcileSoftDeleted(): int
    {
        $count = 0;

        Document::onlyTrashed()->each(function (Document $document) use (&$count) {
            $document->restore();
            $document->update(['status' => StatusDokumen::TidakAktif]);
            $count++;
        });

        return $count;
    }

    public static function deactivate(Document $document): Document
    {
        if ($document->trashed()) {
            $document->restore();
        }

        $data = [
            'status' => StatusDokumen::TidakAktif,
        ];

        if (! $document->tanggal_akhir_inaktif) {
            $masaInaktif = $document->masa_retensi_inaktif ?: '2 Tahun';
            $startDate = $document->tanggal_akhir_retensi ?? Carbon::now();
            $data['tanggal_akhir_inaktif'] = MasaRetensi::endDate($startDate, $masaInaktif);
        }

        $document->update($data);

        return $document->refresh();
    }

    public static function purge(Document $document): void
    {
        if ($document->status !== StatusDokumen::TidakAktif) {
            throw new \InvalidArgumentException('Hanya dokumen tidak aktif yang bisa dihapus permanen.');
        }

        $document->distributions()->delete();
        $document->forceDelete();
    }
}
