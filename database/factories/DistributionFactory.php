<?php

namespace Database\Factories;

use App\Enums\JenisDistribusi;
use App\Enums\SaranaDistribusi;
use App\Models\Distribution;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Distribution>
 */
class DistributionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tanggal' => fake()->date(),
            'document_id' => Document::factory(),
            'jenis' => fake()->randomElement(JenisDistribusi::cases()),
            'pelaksana' => fake()->name(),
            'penerima' => fake()->company(),
            'sarana' => fake()->randomElement(SaranaDistribusi::cases()),
            'keterangan' => fake()->sentence(),
        ];
    }
}
