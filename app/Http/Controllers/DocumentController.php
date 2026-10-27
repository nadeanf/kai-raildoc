<?php

namespace App\Http\Controllers;

use App\Enums\JenisDokumen;
use App\Enums\KategoriDokumen;
use App\Enums\Lingkup;
use App\Enums\StatusDokumen;
use App\Exports\DocumentImportTemplateExport;
use App\Imports\DocumentsImport;
use App\Models\Document;
use App\Models\RetentionSetting;
use App\Support\DocumentPdfExporter;
use App\Support\DocumentRetensi;
use App\Support\MasaRetensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class DocumentController extends Controller
{
    public function index(Request $request): Response
    {
        DocumentRetensi::syncExpired();

        $inactive = $request->boolean('trashed');

        $query = Document::query()
            ->when(
                $inactive,
                fn ($builder) => $builder->where('status', StatusDokumen::TidakAktif),
                fn ($builder) => $builder->where('status', StatusDokumen::Aktif),
            )
            ->when($request->filled('q'), function ($builder) use ($request) {
                $term = '%'.$request->string('q').'%';
                $builder->where(function ($inner) use ($term) {
                    $inner->where('nomor', 'like', $term)
                        ->orWhere('nama', 'like', $term)
                        ->orWhere('klasifikasi', 'like', $term);
                });
            })
            ->when(
                $request->filled('lingkup') && $request->string('lingkup') !== 'Semua',
                fn ($builder) => $builder->where('lingkup', $request->string('lingkup'))
            )
            ->when(
                $request->filled('kategori') && ! in_array($request->string('kategori')->toString(), ['Kategori', 'Semua'], true),
                fn ($builder) => $builder->where('kategori', $request->string('kategori'))
            )
            ->latest('tanggal_rilis')
            ->latest('id');

        $documents = $query->get()->map(fn (Document $document) => $this->transform($document));

        $aktif = Document::query()->where('status', StatusDokumen::Aktif);

        return Inertia::render('Dokumen', [
            'documents' => $documents,
            'stats' => [
                'total' => (clone $aktif)->count(),
                'internal' => (clone $aktif)->where('lingkup', Lingkup::Internal)->count(),
                'eksternal' => (clone $aktif)->where('lingkup', Lingkup::Eksternal)->count(),
            ],
            'filters' => [
                'q' => $request->string('q')->toString(),
                'lingkup' => $request->input('lingkup', 'Semua'),
                'kategori' => $request->input('kategori', 'Kategori'),
                'trashed' => $inactive,
            ],
            'options' => [
                'lingkup' => Lingkup::values(),
                'kategori' => KategoriDokumen::values(),
                'jenis' => JenisDokumen::values(),
                'status' => StatusDokumen::values(),
            ],
            'retention_defaults' => RetentionSetting::query()->whereNull('klasifikasi')->pluck('tahun', 'kategori')->all(),
            'retention_inactive_defaults' => RetentionSetting::query()->whereNull('klasifikasi')->pluck('tahun_inaktif', 'kategori')->all(),
            'retention_rules' => RetentionSetting::query()->get(['kategori', 'klasifikasi', 'tahun', 'tahun_inaktif']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->attachFile($request, $data);
        Document::query()->create($data);

        return redirect()->route('dokumen.index')->with('success', 'Dokumen baru berhasil ditambahkan.');
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $data = $this->validated($request, $document->id);
        $this->attachFile($request, $data, $document);
        $document->update($data);

        return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        if ($document->status === StatusDokumen::TidakAktif) {
            DocumentRetensi::purge($document);

            return redirect()
                ->route('dokumen.index', ['trashed' => 1])
                ->with('success', 'Dokumen dihapus permanen.');
        }

        DocumentRetensi::deactivate($document);

        return redirect()
            ->route('dokumen.index')
            ->with('success', 'Dokumen dihapus dari daftar (tidak aktif).');
    }

    public function updateRetensiInaktif(Request $request, Document $document): RedirectResponse
    {
        $request->validate([
            'masa_retensi_inaktif' => ['required', 'string', 'max:50'],
        ]);

        $rawMasaInaktif = $request->string('masa_retensi_inaktif')->toString();

        if (is_numeric($rawMasaInaktif)) {
            $rawMasaInaktif = ((int) $rawMasaInaktif).' Tahun';
        }

        $masaInaktif = MasaRetensi::normalize($rawMasaInaktif) ?: '2 Tahun';
        $startDate = $document->tanggal_akhir_retensi ?? $document->tanggal_rilis;

        $document->update([
            'masa_retensi_inaktif' => $masaInaktif,
            'tanggal_akhir_inaktif' => MasaRetensi::endDate($startDate, $masaInaktif),
        ]);

        return redirect()
            ->route('dokumen.index', ['trashed' => 1])
            ->with('success', 'Masa retensi inaktif berhasil diperbarui.');
    }

    public function export(Request $request, DocumentPdfExporter $exporter): SymfonyResponse
    {
        DocumentRetensi::syncExpired();

        $documents = Document::query()
            ->where('status', StatusDokumen::Aktif)
            ->when(
                $request->filled('kategori') && ! in_array($request->string('kategori')->toString(), ['Kategori', 'Semua'], true),
                fn ($builder) => $builder->where('kategori', $request->string('kategori'))
            )
            ->orderBy('tanggal_rilis')
            ->orderBy('id')
            ->get();

        $kategori = $request->input('kategori');
        if (in_array($kategori, ['Kategori', 'Semua', null], true)) {
            $kategori = KategoriDokumen::Umum->value;
        }

        return $exporter->download($documents, $kategori);
    }

    public function template(): BinaryFileResponse
    {
        return Excel::download(
            new DocumentImportTemplateExport,
            'template-import-dokumen.xlsx'
        );
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ], [
            'file.required' => 'Pilih file Excel terlebih dahulu.',
            'file.mimes' => 'File harus berformat Excel (.xlsx, .xls) atau CSV.',
        ]);

        try {
            $headingImport = new HeadingRowImport;
            $headings = $headingImport->toArray($request->file('file'));
            $firstSheetHeadings = $headings[0][0] ?? [];
        } catch (\Throwable) {
            return redirect()
                ->route('dokumen.index')
                ->withErrors(['file' => 'File tidak dapat dibaca. Pastikan file Excel valid dan tidak rusak.']);
        }

        $requiredHeadings = ['nomor', 'nama', 'lingkup', 'kategori', 'jenis', 'klasifikasi', 'tanggal_rilis', 'status', 'masa_retensi'];
        if (array_diff($requiredHeadings, $firstSheetHeadings) !== []) {
            return redirect()
                ->route('dokumen.index')
                ->withErrors(['file' => 'Format file tidak sesuai. Pastikan menggunakan Template Daftar Dokumen yang diunduh dari menu ini.']);
        }

        $import = new DocumentsImport;

        Excel::import($import, $request->file('file'));

        $failures = $import->failureMessages();
        $imported = $import->imported;

        if ($imported === 0) {
            $errorMsg = $failures !== []
                ? implode(' | ', array_slice($failures, 0, 5))
                : 'Tidak ada data dokumen yang berhasil diimpor. Pastikan file berisi data dan bukan hanya baris contoh template.';

            return redirect()
                ->route('dokumen.index')
                ->withErrors(['file' => $errorMsg]);
        }

        $message = $imported.' dokumen berhasil diimpor.';

        if ($failures !== []) {
            $message .= ' Sebagian baris gagal: '.implode(' | ', array_slice($failures, 0, 5));
        }

        return redirect()
            ->route('dokumen.index')
            ->with('success', $message);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        if ($request->filled('ruang_lingkup') && ! $request->filled('lingkup')) {
            $request->merge(['lingkup' => $request->input('ruang_lingkup')]);
        }

        if (! $request->filled('masa_retensi') && $request->filled('kategori')) {
            $years = RetentionSetting::getYearsFor(
                $request->string('kategori')->toString(),
                $request->input('klasifikasi')
            );
            $request->merge(['masa_retensi' => $years.' Tahun']);
        }

        if (! $request->filled('masa_retensi_inaktif') && $request->filled('kategori')) {
            $inactiveYears = RetentionSetting::getInactiveYearsFor(
                $request->string('kategori')->toString(),
                $request->input('klasifikasi')
            );
            $request->merge(['masa_retensi_inaktif' => $inactiveYears.' Tahun']);
        }

        $skipInaktifProcessing = false;

        if ($request->filled('masa_retensi')) {
            $rawMasa = $request->string('masa_retensi')->toString();

            if (is_numeric($rawMasa)) {
                $rawMasa = ((int) $rawMasa).' Tahun';
            }

            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawMasa) === 1) {
                $tanggalRilis = $request->input('tanggal_rilis');
                $years = 0;

                if ($tanggalRilis) {
                    $years = max(0, (int) Carbon::parse($tanggalRilis)->diffInYears(
                        Carbon::parse($rawMasa),
                        false
                    ));
                }

                $request->merge([
                    'masa_retensi' => ($years > 0 ? $years : 1).' Tahun',
                    'tanggal_akhir_retensi' => $rawMasa,
                ]);
            } else {
                $masa = MasaRetensi::normalize($rawMasa);
                $tanggalAkhirRetensi = MasaRetensi::endDate($request->input('tanggal_rilis'), $masa);

                // Catatan 1+7: jika masa_retensi berupa teks tanpa angka (misal "Selama Masih Digunakan"),
                // gunakan tahun inaktif sebagai pengganti periode aktif:
                // tanggal_akhir_retensi = tanggal_rilis + inaktif_years
                // tanggal_akhir_inaktif = tanggal_akhir_retensi + inaktif_years (total 2× inaktif dari tanggal_rilis)
                if ($tanggalAkhirRetensi === null && $request->filled('masa_retensi_inaktif')) {
                    $rawMasaInaktif = $request->string('masa_retensi_inaktif')->toString();

                    if (is_numeric($rawMasaInaktif)) {
                        $rawMasaInaktif = ((int) $rawMasaInaktif).' Tahun';
                    }

                    $masaInaktif = MasaRetensi::normalize($rawMasaInaktif) ?: '2 Tahun';
                    $tanggalAkhirRetensiDariInaktif = MasaRetensi::endDate($request->input('tanggal_rilis'), $masaInaktif);
                    $tanggalAkhirInaktif = MasaRetensi::endDate($tanggalAkhirRetensiDariInaktif, $masaInaktif);

                    $request->merge([
                        'masa_retensi' => $masa,
                        'tanggal_akhir_retensi' => $tanggalAkhirRetensiDariInaktif,
                        'masa_retensi_inaktif' => $masaInaktif,
                        'tanggal_akhir_inaktif' => $tanggalAkhirInaktif,
                    ]);
                    $skipInaktifProcessing = true;
                } else {
                    $request->merge([
                        'masa_retensi' => $masa,
                        'tanggal_akhir_retensi' => $tanggalAkhirRetensi,
                    ]);
                }
            }
        }

        if ($request->filled('masa_retensi_inaktif') && ! $skipInaktifProcessing) {
            $rawMasaInaktif = $request->string('masa_retensi_inaktif')->toString();
            if (is_numeric($rawMasaInaktif)) {
                $rawMasaInaktif = ((int) $rawMasaInaktif).' Tahun';
            }
            $masaInaktif = MasaRetensi::normalize($rawMasaInaktif) ?: '2 Tahun';
            $startDate = $request->input('tanggal_akhir_retensi') ?? $request->input('tanggal_rilis');
            $request->merge([
                'masa_retensi_inaktif' => $masaInaktif,
                'tanggal_akhir_inaktif' => MasaRetensi::endDate($startDate, $masaInaktif),
            ]);
        }

        if (! $request->filled('versi')) {
            $request->merge(['versi' => '1.0']);
        }

        if (! $request->filled('status')) {
            $request->merge(['status' => StatusDokumen::Aktif->value]);
        }

        $data = $request->validate([
            'nomor' => [
                'required',
                'string',
                'max:100',
                Rule::unique('documents', 'nomor')->ignore($ignoreId),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'lingkup' => ['required', Rule::enum(Lingkup::class)],
            'kategori' => ['required', Rule::enum(KategoriDokumen::class)],
            'jenis' => ['required', Rule::enum(JenisDokumen::class)],
            'klasifikasi' => ['required', 'string', 'max:150'],
            'versi' => ['nullable', 'string', 'max:50'],
            'tanggal_rilis' => ['required', 'date'],
            'status' => ['required', Rule::enum(StatusDokumen::class)],
            'masa_retensi' => ['required', 'string', 'max:50'],
            'tanggal_akhir_retensi' => ['nullable', 'date'],
            'masa_retensi_inaktif' => ['nullable', 'string', 'max:50'],
            'tanggal_akhir_inaktif' => ['nullable', 'date'],
        ], [
            'nomor.unique' => 'Nomor dokumen sudah digunakan.',
        ]);

        if (
            ($data['status'] ?? null) === StatusDokumen::Aktif->value
            && ! empty($data['tanggal_akhir_retensi'])
            && Carbon::parse($data['tanggal_akhir_retensi'])->lt(Carbon::now())
        ) {
            $data['status'] = StatusDokumen::TidakAktif->value;
        }

        return $data;
    }

    /**
     * Simpan file unggahan (kalau ada) dan tambahkan path-nya ke data dokumen.
     * Aturan validasi file sengaja dipisah dari validated() supaya objek file
     * tidak ikut masuk ke $data.
     *
     * @param  array<string, mixed>  $data
     */
    private function attachFile(Request $request, array &$data, ?Document $document = null): void
    {
        if (! $request->hasFile('file')) {
            return;
        }

        $request->validate([
            'file' => ['file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png', 'max:10240'],
        ]);

        if ($document?->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }

        $file = $request->file('file');
        $data['file_path'] = $file->store('dokumen', 'public');
        $data['file_name'] = $file->getClientOriginalName();
    }

    /**
     * @return array<string, mixed>
     */
    private function transform(Document $document): array
    {
        return [
            'id' => $document->id,
            'id_dokumen' => $document->id,
            'nomor' => $document->nomor,
            'nama' => $document->nama,
            'kategori' => $document->kategori->value,
            'lingkup' => $document->lingkup->value,
            'ruang_lingkup' => $document->lingkup->value,
            'jenis' => $document->jenis->value,
            'klasifikasi' => $document->klasifikasi,
            'versi' => $document->versi,
            'tanggal' => $document->tanggal_rilis?->format('d/m/Y'),
            'tanggal_rilis' => $document->tanggal_rilis?->toDateString(),
            'status' => $document->status->value,
            'retensi' => $document->masa_retensi,
            'masa_retensi' => $document->masa_retensi,
            'retensi_inaktif' => $document->masa_retensi_inaktif ?? '2 Tahun',
            'masa_retensi_inaktif' => $document->masa_retensi_inaktif ?? '2 Tahun',
            'tanggal_akhir_retensi' => $document->tanggal_akhir_retensi?->format('Y-m-d H:i:s'),
            'tanggal_akhir_retensi_formatted' => $document->tanggal_akhir_retensi?->format('d/m/Y'),
            'tanggal_akhir_inaktif' => $document->tanggal_akhir_inaktif?->format('Y-m-d H:i:s'),
            'tanggal_akhir_inaktif_formatted' => $document->tanggal_akhir_inaktif?->format('d/m/Y'),
            'is_inaktif_expired' => $document->tanggal_akhir_inaktif ? $document->tanggal_akhir_inaktif->lt(Carbon::now()) : false,
            'deleted' => $document->status === StatusDokumen::TidakAktif,
            'file_name' => $document->file_name,
            'file_url' => $document->file_path ? '/storage/'.$document->file_path : null,
        ];
    }
}
