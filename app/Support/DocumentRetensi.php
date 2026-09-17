<?php

namespace App\Support;

use App\Enums\StatusDokumen;
use App\Models\Document;
use Illuminate\Support\Carbon;

class DocumentRetensi
{
    /**
     * Expired documents become Tidak Aktif and leave the active list.
     * Soft-deleted legacy rows are aligned to the same status.
     */
    public static function syncExpired(): int
    {
        self::reconcileSoftDeleted();

        return Document::query()
            ->where('status', StatusDokumen::Aktif)
            ->whereNotNull('tanggal_akhir_retensi')
            ->whereDate('tanggal_akhir_retensi', '<', Carbon::today())
            ->update(['status' => StatusDokumen::TidakAktif]);
    }

    /**
     * Convert soft-deleted documents into Tidak Aktif.
     */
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

    /**
     * Remove document from the active list (status Tidak Aktif).
     */
    public static function deactivate(Document $document): Document
    {
        if ($document->trashed()) {
            $document->restore();
        }

        $document->update([
            'status' => StatusDokumen::TidakAktif,
        ]);

        return $document->refresh();
    }

    /**
     * Permanently delete an inactive document (and its distributions).
     */
    public static function purge(Document $document): void
    {
        if ($document->status !== StatusDokumen::TidakAktif) {
            throw new \InvalidArgumentException('Hanya dokumen tidak aktif yang bisa dihapus permanen.');
        }

        $document->distributions()->delete();
        $document->forceDelete();
    }
}
