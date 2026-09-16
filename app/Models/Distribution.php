<?php

namespace App\Models;

use App\Enums\JenisDistribusi;
use App\Enums\SaranaDistribusi;
use Database\Factories\DistributionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tanggal',
    'document_id',
    'jenis',
    'pelaksana',
    'penerima',
    'sarana',
    'keterangan',
])]
class Distribution extends Model
{
    /** @use HasFactory<DistributionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jenis' => JenisDistribusi::class,
            'sarana' => SaranaDistribusi::class,
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class)->withTrashed();
    }
}
