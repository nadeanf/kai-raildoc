<?php

namespace Database\Seeders;

use App\Models\RetentionSetting;
use Illuminate\Database\Seeder;

class RetentionSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            [
                'kategori' => 'Umum',
                'klasifikasi' => null,
                'tahun' => 5,
                'keterangan' => 'Dokumen Umum default 5 Tahun',
            ],
            [
                'kategori' => 'Terbatas',
                'klasifikasi' => null,
                'tahun' => 3,
                'keterangan' => 'Dokumen Terbatas default 3 Tahun',
            ],
            [
                'kategori' => 'Rahasia',
                'klasifikasi' => null,
                'tahun' => 10,
                'keterangan' => 'Dokumen Rahasia default 10 Tahun',
            ],
        ];

        foreach ($defaults as $default) {
            RetentionSetting::firstOrCreate(
                [
                    'kategori' => $default['kategori'],
                    'klasifikasi' => $default['klasifikasi'],
                ],
                $default
            );
        }
    }
}
