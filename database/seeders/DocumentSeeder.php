<?php

namespace Database\Seeders;

use App\Enums\JenisDokumen;
use App\Enums\KategoriDokumen;
use App\Enums\Lingkup;
use App\Enums\StatusDokumen;
use App\Models\Document;
use App\Support\MasaRetensi;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $documents = [
            [
                'nomor' => 'KAI/SMD/001/2026',
                'nama' => 'SOP Pengelolaan Arsip Digital',
                'lingkup' => Lingkup::Internal,
                'kategori' => KategoriDokumen::Umum,
                'jenis' => JenisDokumen::Softcopy,
                'klasifikasi' => 'SOP',
                'versi' => '1.2',
                'tanggal_rilis' => '2026-01-15',
                'status' => StatusDokumen::Aktif,
                'masa_retensi' => '5 Tahun',
            ],
            [
                'nomor' => 'KAI/SMD/002/2026',
                'nama' => 'Surat Edaran Direksi No. 12 Tahun 2026',
                'lingkup' => Lingkup::Internal,
                'kategori' => KategoriDokumen::Terbatas,
                'jenis' => JenisDokumen::Softcopy,
                'klasifikasi' => 'Surat Edaran',
                'versi' => '2.0',
                'tanggal_rilis' => '2026-02-03',
                'status' => StatusDokumen::Aktif,
                'masa_retensi' => '10 Tahun',
            ],
            [
                'nomor' => 'KAI/SMD/003/2026',
                'nama' => 'Kontrak Pengadaan Rel Kereta 2026',
                'lingkup' => Lingkup::Eksternal,
                'kategori' => KategoriDokumen::Rahasia,
                'jenis' => JenisDokumen::Hardcopy,
                'klasifikasi' => 'Kontrak',
                'versi' => '1.0',
                'tanggal_rilis' => '2026-03-20',
                'status' => StatusDokumen::Aktif,
                'masa_retensi' => '15 Tahun',
            ],
            [
                'nomor' => 'KAI/SMD/004/2025',
                'nama' => 'Pedoman Keselamatan Operasi KA',
                'lingkup' => Lingkup::Internal,
                'kategori' => KategoriDokumen::Umum,
                'jenis' => JenisDokumen::Hardcopy,
                'klasifikasi' => 'Pedoman',
                'versi' => '3.1',
                'tanggal_rilis' => '2025-11-08',
                'status' => StatusDokumen::Aktif,
                'masa_retensi' => '8 Tahun',
            ],
            [
                'nomor' => 'KAI/SMD/005/2026',
                'nama' => 'MoU Kerja Sama Logistik Regional',
                'lingkup' => Lingkup::Eksternal,
                'kategori' => KategoriDokumen::Terbatas,
                'jenis' => JenisDokumen::Hardcopy,
                'klasifikasi' => 'Perjanjian',
                'versi' => '1.0',
                'tanggal_rilis' => '2026-04-12',
                'status' => StatusDokumen::Aktif,
                'masa_retensi' => '7 Tahun',
            ],
            [
                'nomor' => 'KAI/SMD/006/2025',
                'nama' => 'Laporan Audit Internal Tahun 2025',
                'lingkup' => Lingkup::Internal,
                'kategori' => KategoriDokumen::Rahasia,
                'jenis' => JenisDokumen::Softcopy,
                'klasifikasi' => 'Laporan Audit',
                'versi' => '1.0',
                'tanggal_rilis' => '2026-01-30',
                'status' => StatusDokumen::TidakAktif,
                'masa_retensi' => '10 Tahun',
            ],
            [
                'nomor' => 'KAI/SMD/007/2026',
                'nama' => 'Formulir Permohonan Akses Dokumen',
                'lingkup' => Lingkup::Internal,
                'kategori' => KategoriDokumen::Umum,
                'jenis' => JenisDokumen::Softcopy,
                'klasifikasi' => 'Formulir',
                'versi' => '1.4',
                'tanggal_rilis' => '2026-05-02',
                'status' => StatusDokumen::Aktif,
                'masa_retensi' => '3 Tahun',
            ],
            [
                'nomor' => 'KAI/SMD/008/2026',
                'nama' => 'Surat Pemberitahuan Mitra Eksternal',
                'lingkup' => Lingkup::Eksternal,
                'kategori' => KategoriDokumen::Umum,
                'jenis' => JenisDokumen::Softcopy,
                'klasifikasi' => 'Surat',
                'versi' => '1.0',
                'tanggal_rilis' => '2026-06-18',
                'status' => StatusDokumen::Aktif,
                'masa_retensi' => '5 Tahun',
                'deleted_at' => now(),
            ],
        ];

        foreach ($documents as $document) {
            $document['tanggal_akhir_retensi'] = MasaRetensi::endDate(
                $document['tanggal_rilis'],
                $document['masa_retensi'],
            );

            Document::withTrashed()->updateOrCreate(
                ['nomor' => $document['nomor']],
                $document,
            );
        }
    }
}
