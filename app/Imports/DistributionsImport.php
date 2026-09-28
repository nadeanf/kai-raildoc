<?php

namespace App\Imports;

use App\Enums\JenisDistribusi;
use App\Enums\SaranaDistribusi;
use App\Models\Distribution;
use App\Models\Document;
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

class DistributionsImport implements SkipsEmptyRows, SkipsOnFailure, ToModel, WithHeadingRow, WithValidation
{
    use SkipsFailures;

    public int $imported = 0;

    public function model(array $row): ?Distribution
    {
        $namaDokumen = trim((string) ($row['nama_dokumen'] ?? ''));

        if ($namaDokumen === '' || str_starts_with(strtoupper($namaDokumen), 'CONTOH')) {
            return null;
        }

        $document = Document::query()->where('nama', $namaDokumen)->first();

        if (! $document) {
            return null;
        }

        $this->imported++;

        return new Distribution([
            'document_id' => $document->id,
            'tanggal' => $this->parseDate($row['tanggal'] ?? null),
            'jenis' => trim((string) $row['jenis']),
            'pelaksana' => trim((string) $row['pelaksana']),
            'penerima' => trim((string) $row['penerima']),
            'sarana' => trim((string) $row['sarana']),
            'keterangan' => trim((string) ($row['keterangan'] ?? '')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tanggal' => ['required'],
            'nama_dokumen' => ['required', 'string', Rule::exists('documents', 'nama')],
            'jenis' => ['required', Rule::enum(JenisDistribusi::class)],
            'pelaksana' => ['required', 'string', 'max:150'],
            'penerima' => ['required', 'string', 'max:255'],
            'sarana' => ['required', Rule::enum(SaranaDistribusi::class)],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function customValidationAttributes(): array
    {
        return [
            'tanggal' => 'Tanggal',
            'nama_dokumen' => 'Nama Dokumen',
            'jenis' => 'Jenis',
            'pelaksana' => 'Pelaksana',
            'penerima' => 'Penerima',
            'sarana' => 'Sarana',
            'keterangan' => 'Keterangan',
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
