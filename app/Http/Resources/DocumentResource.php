<?php

namespace App\Http\Resources;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Document
 */
class DocumentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor' => $this->nomor,
            'nama' => $this->nama,
            'lingkup' => $this->lingkup->value,
            'kategori' => $this->kategori->value,
            'jenis' => $this->jenis->value,
            'klasifikasi' => $this->klasifikasi,
            'versi' => $this->versi,
            'tanggalRilis' => $this->tanggal_rilis?->toDateString(),
            'status' => $this->status->value,
            'masaRetensi' => $this->masa_retensi,
            'tanggalAkhirRetensi' => $this->tanggal_akhir_retensi?->toDateString(),
            'deleted' => $this->trashed(),
            'createdAt' => $this->created_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
