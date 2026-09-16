<?php

namespace Database\Seeders;

use App\Enums\JenisDistribusi;
use App\Enums\SaranaDistribusi;
use App\Models\Distribution;
use App\Models\Document;
use Illuminate\Database\Seeder;

class DistributionSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'nomor' => 'KAI/SMD/001/2026',
                'tanggal' => '2026-04-10',
                'jenis' => JenisDistribusi::Softcopy,
                'pelaksana' => 'Admin KAI',
                'penerima' => 'Divisi Hukum',
                'sarana' => SaranaDistribusi::Email,
                'keterangan' => 'Distribusi SOP arsip digital ke seluruh pejabat divisi.',
            ],
            [
                'nomor' => 'KAI/SMD/003/2026',
                'tanggal' => '2026-04-22',
                'jenis' => JenisDistribusi::Hardcopy,
                'pelaksana' => 'Bagian Umum',
                'penerima' => 'PT Wijaya Karya',
                'sarana' => SaranaDistribusi::Kurir,
                'keterangan' => 'Pengiriman salinan kontrak pengadaan rel.',
            ],
            [
                'nomor' => 'KAI/SMD/004/2025',
                'tanggal' => '2026-05-05',
                'jenis' => JenisDistribusi::Hardcopy,
                'pelaksana' => 'Safety Officer',
                'penerima' => 'Daop 1 Jakarta',
                'sarana' => SaranaDistribusi::PenyerahanLangsung,
                'keterangan' => 'Serah terima pedoman keselamatan operasi.',
            ],
            [
                'nomor' => 'KAI/SMD/002/2026',
                'tanggal' => '2026-05-19',
                'jenis' => JenisDistribusi::Softcopy,
                'pelaksana' => 'Sekretaris Direksi',
                'penerima' => 'Seluruh General Manager',
                'sarana' => SaranaDistribusi::Email,
                'keterangan' => 'Edaran direksi untuk tindak lanjut operasional.',
            ],
            [
                'nomor' => 'KAI/SMD/005/2026',
                'tanggal' => '2026-06-02',
                'jenis' => JenisDistribusi::Hardcopy,
                'pelaksana' => 'Admin KAI',
                'penerima' => 'PT Pos Logistik',
                'sarana' => SaranaDistribusi::Kurir,
                'keterangan' => 'Salinan MoU kerja sama logistik.',
            ],
            [
                'nomor' => 'KAI/SMD/007/2026',
                'tanggal' => '2026-06-21',
                'jenis' => JenisDistribusi::Softcopy,
                'pelaksana' => 'Unit SDM',
                'penerima' => 'Kantor Pusat',
                'sarana' => SaranaDistribusi::Email,
                'keterangan' => 'Formulir akses dokumen versi terbaru.',
            ],
        ];

        foreach ($rows as $row) {
            $document = Document::query()->where('nomor', $row['nomor'])->first();

            if (! $document) {
                continue;
            }

            Distribution::query()->updateOrCreate(
                [
                    'document_id' => $document->id,
                    'tanggal' => $row['tanggal'],
                    'penerima' => $row['penerima'],
                ],
                [
                    'jenis' => $row['jenis'],
                    'pelaksana' => $row['pelaksana'],
                    'sarana' => $row['sarana'],
                    'keterangan' => $row['keterangan'],
                ],
            );
        }
    }
}
