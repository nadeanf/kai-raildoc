<?php

namespace Database\Factories;

use App\Enums\JenisDokumen;
use App\Enums\KategoriDokumen;
use App\Enums\Lingkup;
use App\Enums\StatusDokumen;
use App\Models\Document;
use App\Support\MasaRetensi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    public function definition(): array
    {
        $tanggalRilis = fake()->date();
        $masaRetensi = fake()->randomElement(['3 Tahun', '5 Tahun', '10 Tahun']);

        return [
            'nomor' => 'KAI/SMD/'.fake()->unique()->numerify('###').'/2026',
            'nama' => fake()->sentence(4),
            'lingkup' => fake()->randomElement(Lingkup::cases()),
            'kategori' => fake()->randomElement(KategoriDokumen::cases()),
            'jenis' => fake()->randomElement(JenisDokumen::cases()),
            'klasifikasi' => fake()->randomElement(['SOP', 'Surat', 'Kontrak', 'Laporan', 'Pedoman']),
            'versi' => fake()->randomElement(['1.0', '1.1', '2.0']),
            'tanggal_rilis' => $tanggalRilis,
            'status' => StatusDokumen::Aktif,
            'masa_retensi' => $masaRetensi,
            'tanggal_akhir_retensi' => MasaRetensi::endDate($tanggalRilis, $masaRetensi),
        ];
    }

    public function deleted(): static
    {
        return $this->state(fn () => [
            'deleted_at' => now(),
        ]);
    }
}
