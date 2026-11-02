<?php

namespace Tests\Feature;

use App\Imports\RetentionSettingsImport;
use App\Models\Document;
use App\Models\RetentionSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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
            'tahun_inaktif' => 3,
            'keterangan' => 'Khusus SOP Keuangan',
        ]);

        $response->assertRedirect('/pengaturan');
        $this->assertDatabaseHas('retention_settings', [
            'kategori' => 'Terbatas',
            'klasifikasi' => 'SOP Keuangan',
            'tahun' => 7,
            'tahun_inaktif' => 3,
        ]);

        $setting = RetentionSetting::query()->where('klasifikasi', 'SOP Keuangan')->firstOrFail();

        $updateResponse = $this->put("/pengaturan/{$setting->id}", [
            'kategori' => 'Terbatas',
            'klasifikasi' => 'SOP Keuangan',
            'tahun' => 8,
            'tahun_inaktif' => 4,
            'keterangan' => 'Diperbarui',
        ]);

        $updateResponse->assertRedirect('/pengaturan');
        $this->assertSame(8, $setting->fresh()->tahun);
        $this->assertSame(4, $setting->fresh()->tahun_inaktif);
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

    public function test_can_download_retention_setting_template(): void
    {
        $response = $this->get('/pengaturan-template');
        $response->assertStatus(200);
        $response->assertHeader('content-disposition');
    }

    public function test_import_validation_requires_file(): void
    {
        $response = $this->post('/pengaturan-import', []);
        $response->assertSessionHasErrors('file');
    }

    public function test_retention_settings_import_model_logic(): void
    {
        RetentionSetting::query()->create([
            'kategori' => 'Umum',
            'klasifikasi' => null,
            'tahun' => 5,
            'keterangan' => 'Awal',
        ]);

        $import = new RetentionSettingsImport;

        // Test prepareForValidation with '5 Tahun' and lowercase category
        $prepared = $import->prepareForValidation([
            'kategori' => 'umum',
            'klasifikasi' => 'Pedoman Teknis',
            'masa_retensi' => '5 Tahun',
            'keterangan' => 'Pedoman',
        ], 1);

        $this->assertSame('Umum', $prepared['kategori']);
        $this->assertSame(5, $prepared['tahun']);

        // Model creation
        $model = $import->model($prepared);
        $this->assertNotNull($model);
        $model->save();

        $this->assertDatabaseHas('retention_settings', [
            'kategori' => 'Umum',
            'klasifikasi' => 'Pedoman Teknis',
            'tahun' => 5,
        ]);

        // Model update for existing default
        $updatePrepared = $import->prepareForValidation([
            'kategori' => 'Umum',
            'klasifikasi' => '',
            'tahun' => '7',
            'keterangan' => 'Default baru',
        ], 2);

        $updatedModel = $import->model($updatePrepared);
        $this->assertNotNull($updatedModel);
        $updatedModel->save();

        $this->assertDatabaseHas('retention_settings', [
            'kategori' => 'Umum',
            'klasifikasi' => null,
            'tahun' => 7,
            'keterangan' => 'Default baru',
        ]);

        // Example row is skipped
        $exampleRow = $import->prepareForValidation([
            'kategori' => 'Umum',
            'klasifikasi' => 'Contoh Klasifikasi (hapus baris ini)',
            'tahun' => '5',
        ], 3);
        $this->assertNull($import->model($exampleRow));
    }

    public function test_import_rejects_document_template(): void
    {
        $raw = "Nomor,Nama,Lingkup,Kategori,Jenis,Klasifikasi,Versi,Tanggal Rilis,Status,Masa Retensi\nCONTOH/001/2026,Contoh Dokumen,Internal,Umum,Hardcopy,Pedoman,1.0,2026-01-15,Aktif,3 Tahun\n";
        $file = UploadedFile::fake()->createWithContent('template-dokumen.csv', $raw);

        $response = $this->post('/pengaturan-import', [
            'file' => $file,
        ]);

        $response->assertSessionHasErrors('file');
        $this->assertTrue(str_contains(
            session('errors')->first('file'),
            'Format file tidak sesuai'
        ));
    }

    public function test_import_rejects_empty_or_example_only_retention_template(): void
    {
        $raw = "Kategori,Klasifikasi,Masa Retensi,Keterangan\nUmum,Contoh Klasifikasi (hapus baris ini),5 Tahun,Contoh keterangan\n";
        $file = UploadedFile::fake()->createWithContent('template-retensi.csv', $raw);

        $response = $this->post('/pengaturan-import', [
            'file' => $file,
        ]);

        $response->assertSessionHasErrors('file');
        $this->assertTrue(str_contains(
            session('errors')->first('file'),
            'Tidak ada data aturan retensi yang berhasil diimpor'
        ));
    }
}
