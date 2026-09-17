<?php

namespace App\Http\Requests;

use App\Enums\JenisDistribusi;
use App\Enums\SaranaDistribusi;
use App\Enums\StatusDokumen;
use Illuminate\Validation\Rule;

class UpdateDistributionRequest extends ApiFormRequest
{
    protected function prepareForValidation(): void
    {
        if (! $this->filled('document_id') && $this->filled('dokumen_id')) {
            $this->merge(['document_id' => $this->input('dokumen_id')]);
        }

        if (! $this->filled('document_id') && $this->filled('dokumenId')) {
            $this->merge(['document_id' => $this->input('dokumenId')]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'document_id' => [
                'required',
                'integer',
                Rule::exists('documents', 'id')
                    ->whereNull('deleted_at')
                    ->where('status', StatusDokumen::Aktif->value),
            ],
            'jenis' => ['required', Rule::enum(JenisDistribusi::class)],
            'pelaksana' => ['required', 'string', 'max:150'],
            'penerima' => ['required', 'string', 'max:255'],
            'sarana' => ['required', Rule::enum(SaranaDistribusi::class)],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
