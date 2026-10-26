<?php

namespace App\Imports;

use App\Enums\JenisDokumen;
use App\Enums\KategoriDokumen;
use App\Enums\Lingkup;
use App\Enums\StatusDokumen;
use App\Models\Document;
use App\Support\MasaRetensi;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class DocumentsImport implements SkipsEmptyRows, SkipsOnFailure, ToModel, WithHeadingRow, WithValidation
{
    use SkipsFailures;

    public int $imported = 0;

    public function model(array $row): ?Document
    {
        $nomor = trim((string) ($row['nomor'] ?? ''));

        if ($nomor === '' || str_starts_with(strtoupper($nomor), 'CONTOH')) {
            return null;
        }

        $masa = MasaRetensi::normalize((string) ($row['masa_retensi'] ?? ''));
        $tanggalRilis = $this->parseDate($row['tanggal_rilis'] ?? null);
        $tanggalAkhir = MasaRetensi::endDate($tanggalRilis, $masa);
        $status = trim((string) ($row['status'] ?? StatusDokumen::Aktif->value)) ?: StatusDokumen::Aktif->value;

        $masaInaktifRaw = (string) ($row['masa_retensi_inaktif'] ?? '2 Tahun');
        $masaInaktif = MasaRetensi::normalize($masaInaktifRaw) ?: '2 Tahun';
        $tanggalAkhirInaktif = MasaRetensi::endDate($tanggalAkhir ?? $tanggalRilis, $masaInaktif);

        if (
            $status === StatusDokumen::Aktif->value
            && $tanggalAkhir
            && Carbon::parse($tanggalAkhir)->lt(Carbon::today())
        ) {
            $status = StatusDokumen::TidakAktif->value;
        }

        $this->imported++;

        return new Document([
            'nomor' => $nomor,
            'nama' => trim((string) $row['nama']),
            'lingkup' => trim((string) $row['lingkup']),
            'kategori' => trim((string) $row['kategori']),
            'jenis' => trim((string) $row['jenis']),
            'klasifikasi' => trim((string) $row['klasifikasi']),
            'versi' => trim((string) (($row['versi'] ?? '') ?: '1.0')),
            'tanggal_rilis' => $tanggalRilis,
            'status' => $status,
            'masa_retensi' => $masa,
            'tanggal_akhir_retensi' => $tanggalAkhir,
            'masa_retensi_inaktif' => $masaInaktif,
            'tanggal_akhir_inaktif' => $tanggalAkhirInaktif,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nomor' => ['required', 'string', 'max:100', Rule::unique('documents', 'nomor')],
            'nama' => ['required', 'string', 'max:255'],
            'lingkup' => ['required', Rule::enum(Lingkup::class)],
            'kategori' => ['required', Rule::enum(KategoriDokumen::class)],
            'jenis' => ['required', Rule::enum(JenisDokumen::class)],
            'klasifikasi' => ['required', 'string', 'max:150'],
            'versi' => ['nullable', 'string', 'max:50'],
            'tanggal_rilis' => ['required'],
            'status' => ['required', Rule::enum(StatusDokumen::class)],
            'masa_retensi' => ['required', 'string', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function customValidationAttributes(): array
    {
        return [
            'nomor' => 'Nomor',
            'nama' => 'Nama',
            'lingkup' => 'Lingkup',
            'kategori' => 'Kategori',
            'jenis' => 'Jenis',
            'klasifikasi' => 'Klasifikasi',
            'versi' => 'Versi',
            'tanggal_rilis' => 'Tanggal Rilis',
            'status' => 'Status',
            'masa_retensi' => 'Masa Retensi',
        ];
    }

    private function parseDate(mixed $value): string
    {
        if ($value === null || $value === '') {
            return Carbon::today()->toDateString();
        }

        if (is_numeric($value)) {
            return Carbon::instance(
                Date::excelToDateTimeObject((float) $value)
            )->toDateString();
        }

        return Carbon::parse((string) $value)->toDateString();
    }

    /**
     * @return list<string>
     */
    public function failureMessages(): array
    {
        return collect($this->failures())
            ->map(fn (Failure $failure) => 'Baris '.$failure->row().': '.implode(' ', $failure->errors()))
            ->values()
            ->all();
    }
}
