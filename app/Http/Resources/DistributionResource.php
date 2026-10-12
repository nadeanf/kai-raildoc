<?php

namespace App\Http\Resources;

use App\Models\Distribution;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Distribution
 */
class DistributionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tanggal' => $this->tanggal?->toDateString(),
            'dokumenId' => $this->document_id,
            'namaDokumen' => $this->whenLoaded('document', fn () => $this->document?->nama),
            'nomorDokumen' => $this->whenLoaded('document', fn () => $this->document?->nomor),
            'fileUrl' => $this->whenLoaded('document', fn () => $this->document?->file_url),
            'fileName' => $this->whenLoaded('document', fn () => $this->document?->file_name),
            'jenis' => $this->jenis->value,
            'pelaksana' => $this->pelaksana,
            'penerima' => $this->penerima,
            'sarana' => $this->sarana->value,
            'keterangan' => $this->keterangan,
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
