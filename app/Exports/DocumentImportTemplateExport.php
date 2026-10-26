<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DocumentImportTemplateExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
    public function headings(): array
    {
        return [
            'Nomor',
            'Nama',
            'Lingkup',
            'Kategori',
            'Jenis',
            'Klasifikasi',
            'Versi',
            'Tanggal Rilis',
            'Status',
            'Masa Retensi',
            'Masa Retensi Inaktif',
        ];
    }

    public function array(): array
    {
        return [
            [
                'CONTOH/001/2026',
                'Contoh Nama Dokumen (hapus baris ini)',
                'Internal',
                'Umum',
                'Hardcopy',
                'Pedoman',
                '1.0',
                '2026-01-15',
                'Aktif',
                '3 Tahun',
                '2 Tahun',
            ],
        ];
    }

    public function title(): string
    {
        return 'Template Dokumen';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
