<?php

namespace App\Http\Controllers;

use App\Enums\JenisDistribusi;
use App\Enums\KategoriDokumen;
use App\Enums\SaranaDistribusi;
use App\Enums\StatusDokumen;
use App\Exports\DistributionImportTemplateExport;
use App\Imports\DistributionsImport;
use App\Models\Distribution;
use App\Models\Document;
use App\Support\DistributionPdfExporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class DistributionController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Distribution::query()
            ->with('document')
            ->when($request->filled('q'), function ($builder) use ($request) {
                $term = '%'.$request->string('q').'%';
                $builder->where(function ($inner) use ($term) {
                    $inner->where('pelaksana', 'like', $term)
                        ->orWhere('penerima', 'like', $term)
                        ->orWhere('keterangan', 'like', $term)
                        ->orWhereHas('document', fn ($document) => $document->where('nama', 'like', $term));
                });
            })
            ->when(
                $request->filled('jenis') && ! in_array($request->string('jenis')->toString(), ['Jenis Distribusi', 'Semua'], true),
                fn ($builder) => $builder->where('jenis', $request->string('jenis'))
            )
            ->when(
                $request->filled('sarana') && ! in_array($request->string('sarana')->toString(), ['Sarana', 'Semua'], true),
                fn ($builder) => $builder->where('sarana', $request->string('sarana'))
            )
            ->latest('tanggal')
            ->latest('id');

        $distributions = $query->get()->map(fn (Distribution $item) => $this->transform($item));

        return Inertia::render('Distribusi', [
            'distributions' => $distributions,
            'documents' => Document::query()
                ->where('status', StatusDokumen::Aktif)
                ->orderBy('nama')
                ->get(['id', 'nama', 'nomor', 'kategori'])
                ->map(fn (Document $document) => [
                    'id' => $document->id,
                    'nama' => $document->nama,
                    'nomor' => $document->nomor,
                    'kategori' => $document->kategori?->value ?? $document->kategori,
                ]),
            'stats' => [
                'total' => Distribution::query()->count(),
                'email' => Distribution::query()->where('sarana', SaranaDistribusi::Email)->count(),
                'kurir' => Distribution::query()->where('sarana', SaranaDistribusi::Kurir)->count(),
                'penyerahanLangsung' => Distribution::query()
                    ->where('sarana', SaranaDistribusi::PenyerahanLangsung)
                    ->count(),
            ],
            'filters' => [
                'q' => $request->string('q')->toString(),
                'jenis' => $request->input('jenis', 'Jenis Distribusi'),
                'sarana' => $request->input('sarana', 'Sarana'),
            ],
            'options' => [
                'jenis' => JenisDistribusi::values(),
                'sarana' => SaranaDistribusi::values(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Distribution::query()->create($this->validated($request));

        return redirect()->route('distribusi.index')->with('success', 'Distribusi baru berhasil ditambahkan.');
    }

    public function update(Request $request, Distribution $distribution): RedirectResponse
    {
        $distribution->update($this->validated($request));

        return redirect()->route('distribusi.index')->with('success', 'Distribusi berhasil diperbarui.');
    }

    public function destroy(Distribution $distribution): RedirectResponse
    {
        $distribution->delete();

        return redirect()->route('distribusi.index')->with('success', 'Distribusi berhasil dihapus.');
    }

    public function export(Request $request, DistributionPdfExporter $exporter): SymfonyResponse
    {
        $distributions = Distribution::query()
            ->with('document')
            ->when(
                $request->filled('kategori') && ! in_array($request->string('kategori')->toString(), ['Kategori', 'Semua'], true),
                fn ($builder) => $builder->whereHas(
                    'document',
                    fn ($document) => $document->where('kategori', $request->string('kategori')->toString())
                )
            )
            ->when(
                $request->filled('jenis') && ! in_array($request->string('jenis')->toString(), ['Jenis Distribusi', 'Semua'], true),
                fn ($builder) => $builder->where('jenis', $request->string('jenis'))
            )
            ->when(
                $request->filled('sarana') && ! in_array($request->string('sarana')->toString(), ['Sarana', 'Semua'], true),
                fn ($builder) => $builder->where('sarana', $request->string('sarana'))
            )
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $kategori = $request->input('kategori');
        if (in_array($kategori, ['Kategori', 'Semua', null], true)) {
            $kategori = KategoriDokumen::Umum->value;
        }

        return $exporter->download($distributions, $kategori);
    }

    public function template(): BinaryFileResponse
    {
        return Excel::download(
            new DistributionImportTemplateExport,
            'template-import-distribusi.xlsx'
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
                ->route('distribusi.index')
                ->withErrors(['file' => 'File tidak dapat dibaca. Pastikan file Excel valid dan tidak rusak.']);
        }

        $requiredHeadings = ['tanggal', 'nama_dokumen', 'jenis', 'pelaksana', 'penerima', 'sarana'];
        if (array_diff($requiredHeadings, $firstSheetHeadings) !== []) {
            return redirect()
                ->route('distribusi.index')
                ->withErrors(['file' => 'Format file tidak sesuai. Pastikan menggunakan Template Distribusi Dokumen yang diunduh dari menu ini.']);
        }

        $import = new DistributionsImport;

        Excel::import($import, $request->file('file'));

        $failures = $import->failureMessages();
        $imported = $import->imported;

        if ($imported === 0) {
            $errorMsg = $failures !== []
                ? implode(' | ', array_slice($failures, 0, 5))
                : 'Tidak ada data distribusi yang berhasil diimpor. Pastikan file berisi data dan bukan hanya baris contoh template.';

            return redirect()
                ->route('distribusi.index')
                ->withErrors(['file' => $errorMsg]);
        }

        $message = $imported.' distribusi berhasil diimpor.';

        if ($failures !== []) {
            $message .= ' Sebagian baris gagal: '.implode(' | ', array_slice($failures, 0, 5));
        }

        return redirect()
            ->route('distribusi.index')
            ->with('success', $message);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        if ($request->filled('jenis_informasi') && ! $request->filled('jenis')) {
            $request->merge(['jenis' => $request->input('jenis_informasi')]);
        }

        if ($request->filled('pelaksana_distribusi') && ! $request->filled('pelaksana')) {
            $request->merge(['pelaksana' => $request->input('pelaksana_distribusi')]);
        }

        if ($request->filled('pihak_pengguna_penerima') && ! $request->filled('penerima')) {
            $request->merge(['penerima' => $request->input('pihak_pengguna_penerima')]);
        }

        if ($request->filled('sarana_media_distribusi') && ! $request->filled('sarana')) {
            $request->merge(['sarana' => $request->input('sarana_media_distribusi')]);
        }

        if (! $request->filled('document_id')) {
            if ($request->filled('nomor_dokumen')) {
                $nomor = trim($request->string('nomor_dokumen')->toString());

                $document = Document::query()
                    ->where('status', StatusDokumen::Aktif)
                    ->where('nomor', $nomor)
                    ->first();

                if ($document) {
                    $request->merge([
                        'document_id' => $document->id,
                        'nama_informasi_dokumen' => $document->nama,
                    ]);
                }
            } elseif ($request->filled('nama_informasi_dokumen')) {
                $nama = trim($request->string('nama_informasi_dokumen')->toString());

                $document = Document::query()
                    ->where('status', StatusDokumen::Aktif)
                    ->whereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])
                    ->first();

                if ($document) {
                    $request->merge([
                        'document_id' => $document->id,
                        'nama_informasi_dokumen' => $document->nama,
                    ]);
                }
            }
        }

        try {
            $data = $request->validate([
                'tanggal' => ['required', 'date'],
                'document_id' => [
                    'required',
                    'integer',
                    Rule::exists('documents', 'id')
                        ->whereNull('deleted_at')
                        ->where('status', StatusDokumen::Aktif->value),
                ],
                'jenis' => ['required', Rule::enum(JenisDistribusi::class)],
                'pelaksana' => ['required', 'string', 'max:150'],
                'penerima' => ['required', 'string', 'max:255'],
                'sarana' => ['required', Rule::enum(SaranaDistribusi::class)],
                'keterangan' => ['nullable', 'string', 'max:1000'],
            ], [
                'document_id.required' => 'Nama dokumen harus sama persis dengan yang ada di Daftar Dokumen (Aktif).',
                'document_id.exists' => 'Dokumen tidak ditemukan atau tidak aktif di Daftar Dokumen.',
            ]);
        } catch (ValidationException $exception) {
            $errors = $exception->errors();
            $map = [
                'document_id' => 'nama_informasi_dokumen',
                'jenis' => 'jenis_informasi',
                'pelaksana' => 'pelaksana_distribusi',
                'penerima' => 'pihak_pengguna_penerima',
                'sarana' => 'sarana_media_distribusi',
            ];

            $mapped = [];
            foreach ($errors as $field => $messages) {
                $mapped[$map[$field] ?? $field] = $messages;
            }

            throw ValidationException::withMessages($mapped);
        }

        return [
            'tanggal' => $data['tanggal'],
            'document_id' => $data['document_id'],
            'jenis' => $data['jenis'],
            'pelaksana' => $data['pelaksana'],
            'penerima' => $data['penerima'],
            'sarana' => $data['sarana'],
            'keterangan' => $data['keterangan'] ?? null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function transform(Distribution $item): array
    {
        return [
            'id' => $item->id,
            'id_distribusi' => $item->id,
            'tanggal' => $item->tanggal?->format('d/m/Y'),
            'tanggal_raw' => $item->tanggal?->toDateString(),
            'tanggal_label' => $item->tanggal?->format('d/m/Y'),
            'document_id' => $item->document_id,
            'nomor_dokumen' => $item->document?->nomor,
            'nomor' => $item->document?->nomor,
            'nama' => $item->document?->nama,
            'nama_dokumen' => $item->document?->nama,
            'nama_informasi_dokumen' => $item->document?->nama,
            'kategori' => $item->document?->kategori?->value,
            'jenis' => $item->jenis->value,
            'jenis_informasi' => $item->jenis->value,
            'pelaksana' => $item->pelaksana,
            'pelaksana_distribusi' => $item->pelaksana,
            'penerima' => $item->penerima,
            'pihak_pengguna_penerima' => $item->penerima,
            'sarana' => $item->sarana->value,
            'sarana_media_distribusi' => $item->sarana->value,
            'keterangan' => $item->keterangan,

            // untuk preview file (diambil dari dokumen induk)
            'file_url' => $item->document?->file_url,
            'file_name' => $item->document?->file_name,
        ];
    }
}
