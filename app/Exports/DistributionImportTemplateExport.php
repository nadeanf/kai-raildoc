<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DistributionImportTemplateExport implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
{
    public function headings(): array
    {
        return [
            'Tanggal',
            'Nama Dokumen',
            'Jenis',
            'Pelaksana',
            'Penerima',
            'Sarana',
            'Keterangan',
        ];
    }

    public function array(): array
    {
        return [
            [
                '2026-01-15',
                'Nama dokumen harus sama persis dgn Daftar Dokumen (hapus baris ini)',
                'Hardcopy',
                'Contoh Nama Pelaksana',
                'Contoh Nama Penerima',
                'Email',
                'Contoh keterangan (boleh kosong)',
            ],
        ];
    }

    public function title(): string
    {
        return 'Template Distribusi';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
