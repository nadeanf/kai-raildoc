<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Support\DocumentReference;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DocumentReferenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_to_roman_converts_all_months(): void
    {
        $expected = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];

        foreach ($expected as $month => $roman) {
            $this->assertSame($roman, DocumentReference::toRoman($month));
        }
    }

    public function test_business_area_returns_b060(): void
    {
        $this->assertSame('B060 - Yogyakarta', DocumentReference::businessArea());
    }

    public function test_monthly_sequence_and_reference_generation(): void
    {
        Carbon::setTestNow('2026-09-26 12:00:00');

        // Without documents, sequence defaults to 1
        $ref = DocumentReference::generate();
        $this->assertSame('1/IX/2026', $ref);

        // Create 3 documents in September 2026
        Document::query()->create([
            'nomor' => 'DOC/001/09/2026',
            'nama' => 'Dokumen 1',
            'lingkup' => 'Internal',
            'kategori' => 'Umum',
            'jenis' => 'Hardcopy',
            'klasifikasi' => 'Umum',
            'tanggal_rilis' => '2026-09-05',
            'status' => 'Aktif',
            'masa_retensi' => '5 Tahun',
        ]);

        Document::query()->create([
            'nomor' => 'DOC/002/09/2026',
            'nama' => 'Dokumen 2',
            'lingkup' => 'Internal',
            'kategori' => 'Umum',
            'jenis' => 'Hardcopy',
            'klasifikasi' => 'Umum',
            'tanggal_rilis' => '2026-09-10',
            'status' => 'Aktif',
            'masa_retensi' => '5 Tahun',
        ]);

        Document::query()->create([
            'nomor' => 'DOC/003/09/2026',
            'nama' => 'Dokumen 3',
            'lingkup' => 'Internal',
            'kategori' => 'Umum',
            'jenis' => 'Hardcopy',
            'klasifikasi' => 'Umum',
            'tanggal_rilis' => '2026-09-20',
            'status' => 'Aktif',
            'masa_retensi' => '5 Tahun',
        ]);

        // Sequence should be based on number of documents (3) in September
        $this->assertSame(3, DocumentReference::getMonthlySequence());
        $this->assertSame('3/IX/2026', DocumentReference::generate());

        // Custom sequence (e.g. filtered documents count)
        $this->assertSame('5/IX/2026', DocumentReference::generate(customSequence: 5));

        // In October (new month, 0 documents), sequence resets to 1
        Carbon::setTestNow('2026-10-01 08:00:00');
        $this->assertSame(1, DocumentReference::getMonthlySequence());
        $this->assertSame('1/X/2026', DocumentReference::generate());
    }

    public function test_document_and_distribution_pdf_exports_work(): void
    {
        $doc = Document::query()->create([
            'nomor' => 'DOC/PDF/01',
            'nama' => 'Dokumen PDF',
            'lingkup' => 'Internal',
            'kategori' => 'Umum',
            'jenis' => 'Hardcopy',
            'klasifikasi' => 'Umum',
            'tanggal_rilis' => '2026-09-01',
            'status' => 'Aktif',
            'masa_retensi' => '5 Tahun',
        ]);

        $responseDoc = $this->get('/dokumen-export?kategori=Umum');
        $responseDoc->assertStatus(200);
        $this->assertSame('application/pdf', $responseDoc->headers->get('content-type'));

        $responseDist = $this->get('/distribusi-export?kategori=Umum');
        $responseDist->assertStatus(200);
        $this->assertSame('application/pdf', $responseDist->headers->get('content-type'));
    }
}
