<?php

namespace App\Imports;

use App\Enums\KategoriDokumen;
use App\Models\RetentionSetting;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;

class RetentionSettingsImport implements SkipsEmptyRows, SkipsOnFailure, ToModel, WithHeadingRow, WithValidation
{
    use SkipsFailures;

    public int $imported = 0;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function prepareForValidation(array $data, int $index): array
    {
        if (isset($data['kategori'])) {
            $data['kategori'] = ucfirst(strtolower(trim((string) $data['kategori'])));
        }

        if (isset($data['klasifikasi'])) {
            $klasifikasi = trim((string) $data['klasifikasi']);
            $data['klasifikasi'] = $klasifikasi !== '' ? $klasifikasi : null;
        } else {
            $data['klasifikasi'] = null;
        }

        $tahunRaw = $data['tahun'] ?? $data['masa_retensi'] ?? $data['masa_retensi_tahun'] ?? $data['masa_retensi_aktif'] ?? null;
        if ($tahunRaw !== null) {
            if (preg_match('/(\d+)/', (string) $tahunRaw, $matches)) {
                $data['tahun'] = (int) $matches[1];
            } else {
                $data['tahun'] = $tahunRaw;
            }
        }

        $tahunInaktifRaw = $data['tahun_inaktif'] ?? $data['masa_retensi_inaktif'] ?? null;
        if ($tahunInaktifRaw !== null) {
            if (preg_match('/(\d+)/', (string) $tahunInaktifRaw, $matches)) {
                $data['tahun_inaktif'] = (int) $matches[1];
            } else {
                $data['tahun_inaktif'] = $tahunInaktifRaw;
            }
        } else {
            $data['tahun_inaktif'] = 2;
        }

        if (isset($data['keterangan'])) {
            $keterangan = trim((string) $data['keterangan']);
            $data['keterangan'] = $keterangan !== '' ? $keterangan : null;
        }

        return $data;
    }

    public function model(array $row): ?RetentionSetting
    {
        $kategori = trim((string) ($row['kategori'] ?? ''));
        $klasifikasi = isset($row['klasifikasi']) && trim((string) $row['klasifikasi']) !== ''
            ? trim((string) $row['klasifikasi'])
            : null;
        $keterangan = isset($row['keterangan']) && trim((string) $row['keterangan']) !== ''
            ? trim((string) $row['keterangan'])
            : null;

        if (
            ($klasifikasi !== null && (str_starts_with(strtoupper($klasifikasi), 'CONTOH') || str_contains(strtoupper($klasifikasi), 'HAPUS BARIS INI')))
            || ($keterangan !== null && str_contains(strtoupper($keterangan), 'HAPUS BARIS INI'))
        ) {
            return null;
        }

        $tahun = (int) ($row['tahun'] ?? 0);
        if ($tahun <= 0) {
            return null;
        }

        $tahunInaktif = (int) ($row['tahun_inaktif'] ?? 2);
        if ($tahunInaktif <= 0) {
            $tahunInaktif = 2;
        }

        $setting = RetentionSetting::query()
            ->where('kategori', $kategori)
            ->where(function ($query) use ($klasifikasi) {
                if ($klasifikasi === null) {
                    $query->whereNull('klasifikasi');
                } else {
                    $query->where('klasifikasi', $klasifikasi);
                }
            })
            ->first();

        $this->imported++;

        if ($setting) {
            $setting->tahun = $tahun;
            $setting->tahun_inaktif = $tahunInaktif;
            $setting->keterangan = $keterangan;

            return $setting;
        }

        return new RetentionSetting([
            'kategori' => $kategori,
            'klasifikasi' => $klasifikasi,
            'tahun' => $tahun,
            'tahun_inaktif' => $tahunInaktif,
            'keterangan' => $keterangan,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kategori' => ['required', Rule::enum(KategoriDokumen::class)],
            'klasifikasi' => ['nullable', 'string', 'max:150'],
            'tahun' => ['required', 'integer', 'min:1', 'max:100'],
            'tahun_inaktif' => ['nullable', 'integer', 'min:1', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function customValidationAttributes(): array
    {
        return [
            'kategori' => 'Kategori',
            'klasifikasi' => 'Klasifikasi',
            'tahun' => 'Masa Retensi (Tahun)',
            'tahun_inaktif' => 'Masa Retensi Inaktif (Tahun)',
            'keterangan' => 'Keterangan',
        ];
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
