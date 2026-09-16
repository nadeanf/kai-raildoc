<?php

namespace App\Http\Controllers;

use App\Enums\JenisDokumen;
use App\Enums\KategoriDokumen;
use App\Enums\Lingkup;
use App\Enums\StatusDokumen;
use App\Models\Document;
use App\Support\DocumentPdfExporter;
use App\Support\DocumentRetensi;
use App\Support\MasaRetensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class DocumentController extends Controller
{
    public function index(Request $request): Response
    {
        DocumentRetensi::syncExpired();

        $trashed = $request->boolean('trashed');

        $query = Document::query()
            ->when(
                $trashed,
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
                'trashed' => $trashed,
            ],
            'options' => [
                'lingkup' => Lingkup::values(),
                'kategori' => KategoriDokumen::values(),
                'jenis' => JenisDokumen::values(),
                'status' => StatusDokumen::values(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Document::query()->create($data);

        return redirect()->route('dokumen.index')->with('success', 'Dokumen baru berhasil ditambahkan.');
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $data = $this->validated($request, $document->id);
        $document->update($data);

        return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        DocumentRetensi::deactivate($document);

        return redirect()->route('dokumen.index')->with('success', 'Dokumen dipindahkan ke daftar tidak aktif.');
    }

    public function restore(int $document): RedirectResponse
    {
        $record = Document::query()
            ->where('status', StatusDokumen::TidakAktif)
            ->findOrFail($document);

        DocumentRetensi::restore($record);

        return redirect()->route('dokumen.index', ['trashed' => 1])->with('success', 'Dokumen berhasil dipulihkan menjadi aktif.');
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

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        if ($request->filled('ruang_lingkup') && ! $request->filled('lingkup')) {
            $request->merge(['lingkup' => $request->input('ruang_lingkup')]);
        }

        if ($request->filled('masa_retensi')) {
            $rawMasa = $request->string('masa_retensi')->toString();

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
                $request->merge([
                    'masa_retensi' => $masa,
                    'tanggal_akhir_retensi' => MasaRetensi::endDate($request->input('tanggal_rilis'), $masa),
                ]);
            }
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
                Rule::unique('documents', 'nomor')->ignore($ignoreId)->whereNull('deleted_at'),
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
        ]);

        if (
            ($data['status'] ?? null) === StatusDokumen::Aktif->value
            && ! empty($data['tanggal_akhir_retensi'])
            && Carbon::parse($data['tanggal_akhir_retensi'])->lt(Carbon::today())
        ) {
            $data['status'] = StatusDokumen::TidakAktif->value;
        }

        return $data;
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
            'tanggal_akhir_retensi' => $document->tanggal_akhir_retensi?->toDateString(),
            'deleted' => $document->status === StatusDokumen::TidakAktif,
        ];
    }
}
