<?php

namespace App\Models;

use App\Enums\JenisDokumen;
use App\Enums\KategoriDokumen;
use App\Enums\Lingkup;
use App\Enums\StatusDokumen;
use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'nomor',
    'nama',
    'lingkup',
    'kategori',
    'jenis',
    'klasifikasi',
    'versi',
    'tanggal_rilis',
    'status',
    'masa_retensi',
    'tanggal_akhir_retensi',
    'masa_retensi_inaktif',
    'tanggal_akhir_inaktif',
    'file_path',
    'file_name',
])]
class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'lingkup' => Lingkup::class,
            'kategori' => KategoriDokumen::class,
            'jenis' => JenisDokumen::class,
            'status' => StatusDokumen::class,
            'tanggal_rilis' => 'date',
            'tanggal_akhir_retensi' => 'datetime',
            'tanggal_akhir_inaktif' => 'datetime',
        ];
    }

    protected function fileUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->file_path
                ? '/storage/'.ltrim($this->file_path, '/')
                : null
        );
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }
}
