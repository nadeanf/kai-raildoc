<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\RetentionSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetentionSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_retention_settings_page(): void
    {
        RetentionSetting::query()->create([
            'kategori' => 'Umum',
            'klasifikasi' => null,
            'tahun' => 5,
            'keterangan' => 'Umum 5 Tahun',
        ]);

        $response = $this->get('/pengaturan');
        $response->assertStatus(200);
    }

    public function test_can_create_and_update_retention_settings(): void
    {
        $response = $this->post('/pengaturan', [
            'kategori' => 'Terbatas',
            'klasifikasi' => 'SOP Keuangan',
            'tahun' => 7,
            'keterangan' => 'Khusus SOP Keuangan',
        ]);

        $response->assertRedirect('/pengaturan');
        $this->assertDatabaseHas('retention_settings', [
            'kategori' => 'Terbatas',
            'klasifikasi' => 'SOP Keuangan',
            'tahun' => 7,
        ]);

        $setting = RetentionSetting::query()->where('klasifikasi', 'SOP Keuangan')->firstOrFail();

        $updateResponse = $this->put("/pengaturan/{$setting->id}", [
            'kategori' => 'Terbatas',
            'klasifikasi' => 'SOP Keuangan',
            'tahun' => 8,
            'keterangan' => 'Diperbarui',
        ]);

        $updateResponse->assertRedirect('/pengaturan');
        $this->assertSame(8, $setting->fresh()->tahun);
    }

    public function test_document_store_uses_retention_setting_default(): void
    {
        RetentionSetting::query()->create([
            'kategori' => 'Terbatas',
            'klasifikasi' => null,
            'tahun' => 3,
            'keterangan' => 'Terbatas 3 Tahun',
        ]);

        $response = $this->post('/dokumen', [
            'nomor' => 'KAI/DOC/2026/01',
            'nama' => 'Pedoman Operasional',
            'lingkup' => 'Internal',
            'kategori' => 'Terbatas',
            'jenis' => 'Softcopy',
            'klasifikasi' => 'Operasional',
            'tanggal_rilis' => '2026-09-01',
            'status' => 'Aktif',
            'versi' => '1.0',
            // masa_retensi omitted, should auto-populate from RetentionSetting (3 Tahun)
        ]);

        $response->assertRedirect('/dokumen');

        $doc = Document::query()->where('nomor', 'KAI/DOC/2026/01')->firstOrFail();
        $this->assertSame('3 Tahun', $doc->masa_retensi);
    }

    public function test_document_store_normalizes_numeric_masa_retensi_to_tahun(): void
    {
        $response = $this->post('/dokumen', [
            'nomor' => 'KAI/DOC/2026/02',
            'nama' => 'Instruksi Kerja',
            'lingkup' => 'Internal',
            'kategori' => 'Umum',
            'jenis' => 'Hardcopy',
            'klasifikasi' => 'Umum',
            'tanggal_rilis' => '2026-09-01',
            'status' => 'Aktif',
            'versi' => '1.0',
            'masa_retensi' => '10', // Pure number, should normalize to '10 Tahun'
        ]);

        $response->assertRedirect('/dokumen');

        $doc = Document::query()->where('nomor', 'KAI/DOC/2026/02')->firstOrFail();
        $this->assertSame('10 Tahun', $doc->masa_retensi);
    }

    public function test_distribution_store_resolves_document_via_nomor_dokumen(): void
    {
        $doc = Document::query()->create([
            'nomor' => 'KAI/DIST/DOC/01',
            'nama' => 'Surat Keputusan',
            'lingkup' => 'Internal',
            'kategori' => 'Umum',
            'jenis' => 'Softcopy',
            'klasifikasi' => 'Umum',
            'tanggal_rilis' => '2026-09-01',
            'status' => 'Aktif',
            'masa_retensi' => '5 Tahun',
        ]);

        $response = $this->post('/distribusi', [
            'tanggal' => '2026-09-26',
            'nomor_dokumen' => 'KAI/DIST/DOC/01', // Document ID omitted, resolved by nomor_dokumen
            'jenis' => 'Softcopy',
            'pelaksana' => 'Admin Unit',
            'penerima' => 'Manager HR',
            'sarana' => 'Email',
            'keterangan' => 'Distribusi awal',
        ]);

        $response->assertRedirect('/distribusi');
        $this->assertDatabaseHas('distributions', [
            'document_id' => $doc->id,
            'penerima' => 'Manager HR',
        ]);
    }
}
