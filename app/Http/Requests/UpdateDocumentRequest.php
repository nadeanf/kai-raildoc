<?php

namespace App\Http\Requests;

use App\Enums\JenisDokumen;
use App\Enums\KategoriDokumen;
use App\Enums\Lingkup;
use App\Enums\StatusDokumen;
use App\Support\MasaRetensi;
use Illuminate\Validation\Rule;

class UpdateDocumentRequest extends ApiFormRequest
{
    protected function prepareForValidation(): void
    {
        $this->mergeCamelCase([
            'tanggal_rilis' => 'tanggalRilis',
            'masa_retensi' => 'masaRetensi',
            'tanggal_akhir_retensi' => 'tanggalAkhirRetensi',
        ]);

        if ($this->filled('masa_retensi')) {
            $masaRetensi = MasaRetensi::normalize($this->string('masa_retensi')->toString());
            $this->merge([
                'masa_retensi' => $masaRetensi,
                'tanggal_akhir_retensi' => MasaRetensi::endDate(
                    $this->input('tanggal_rilis'),
                    $masaRetensi,
                ),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $documentId = $this->route('document');

        return [
            'nomor' => [
                'required',
                'string',
                'max:100',
                Rule::unique('documents', 'nomor')->ignore($documentId)->whereNull('deleted_at'),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'lingkup' => ['required', Rule::enum(Lingkup::class)],
            'kategori' => ['required', Rule::enum(KategoriDokumen::class)],
            'jenis' => ['required', Rule::enum(JenisDokumen::class)],
            'klasifikasi' => ['required', 'string', 'max:150'],
            'versi' => ['nullable', 'string', 'max:50'],
            'tanggal_rilis' => ['required', 'date'],
            'status' => ['required', Rule::enum(StatusDokumen::class)],
            'masa_retensi' => ['required', 'string', 'max:50'],
            'tanggal_akhir_retensi' => ['nullable', 'date'],
        ];
    }
}
