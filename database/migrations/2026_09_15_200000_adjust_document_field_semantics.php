<?php

use App\Enums\JenisDokumen;
use App\Enums\KategoriDokumen;
use App\Enums\StatusDokumen;
use App\Support\MasaRetensi;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->date('tanggal_akhir_retensi')->nullable()->after('masa_retensi');
        });

        $documents = DB::table('documents')->get();

        foreach ($documents as $document) {
            $oldKategori = $document->kategori;
            $oldKlasifikasi = $document->klasifikasi;
            $oldJenis = $document->jenis;
            $oldStatus = $document->status;

            $kategori = in_array($oldKlasifikasi, KategoriDokumen::values(), true)
                ? $oldKlasifikasi
                : KategoriDokumen::Umum->value;

            $jenis = in_array($oldJenis, JenisDokumen::values(), true)
                ? $oldJenis
                : JenisDokumen::Softcopy->value;

            $status = match ($oldStatus) {
                StatusDokumen::Aktif->value => StatusDokumen::Aktif->value,
                'Tidak Aktif', 'Nonaktif', 'Arsip' => StatusDokumen::TidakAktif->value,
                default => StatusDokumen::Aktif->value,
            };

            $masaRetensi = MasaRetensi::normalize($document->masa_retensi) ?? $document->masa_retensi;

            DB::table('documents')->where('id', $document->id)->update([
                'kategori' => $kategori,
                'jenis' => $jenis,
                'klasifikasi' => $oldKategori ?: $oldJenis,
                'status' => $status,
                'masa_retensi' => $masaRetensi,
                'tanggal_akhir_retensi' => MasaRetensi::endDate($document->tanggal_rilis, $masaRetensi),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn('tanggal_akhir_retensi');
        });
    }
};
