<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RetentionSettingImportTemplateExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
    public function headings(): array
    {
        return [
            'Kategori',
            'Klasifikasi',
            'Masa Retensi Aktif',
            'Masa Retensi Inaktif',
            'Keterangan',
        ];
    }

    public function array(): array
    {
        return [
            [
                'Umum',
                'Pedoman (hapus baris ini jika tidak diperlukan)',
                '5 Tahun',
                '2 Tahun',
                'Contoh keterangan (boleh kosong)',
            ],
            [
                'Terbatas',
                '',
                '3 Tahun',
                '2 Tahun',
                'Default retensi dokumen terbatas (kosongkan klasifikasi untuk default)',
            ],
        ];
    }

    public function title(): string
    {
        return 'Template Pengaturan Retensi';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
