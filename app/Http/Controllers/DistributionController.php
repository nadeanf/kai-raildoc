<?php

namespace App\Http\Controllers;

use App\Enums\JenisDistribusi;
use App\Enums\SaranaDistribusi;
use App\Models\Distribution;
use App\Models\Document;
use App\Support\DistributionPdfExporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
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
                ->orderBy('nama')
                ->get(['id', 'nama', 'nomor'])
                ->map(fn (Document $document) => [
                    'id' => $document->id,
                    'nama' => $document->nama,
                    'nomor' => $document->nomor,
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

        return $exporter->download($distributions);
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

        if ($request->filled('nama_informasi_dokumen') && ! $request->filled('document_id')) {
            $document = Document::query()
                ->where('nama', $request->string('nama_informasi_dokumen')->toString())
                ->first();

            if ($document) {
                $request->merge(['document_id' => $document->id]);
            }
        }

        return $request->validate([
            'tanggal' => ['required', 'date'],
            'document_id' => ['required', 'integer', Rule::exists('documents', 'id')->whereNull('deleted_at')],
            'jenis' => ['required', Rule::enum(JenisDistribusi::class)],
            'pelaksana' => ['required', 'string', 'max:150'],
            'penerima' => ['required', 'string', 'max:255'],
            'sarana' => ['required', Rule::enum(SaranaDistribusi::class)],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);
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
            'nama' => $item->document?->nama,
            'nama_dokumen' => $item->document?->nama,
            'nama_informasi_dokumen' => $item->document?->nama,
            'jenis' => $item->jenis->value,
            'jenis_informasi' => $item->jenis->value,
            'pelaksana' => $item->pelaksana,
            'pelaksana_distribusi' => $item->pelaksana,
            'penerima' => $item->penerima,
            'pihak_pengguna_penerima' => $item->penerima,
            'sarana' => $item->sarana->value,
            'sarana_media_distribusi' => $item->sarana->value,
            'keterangan' => $item->keterangan,
        ];
    }
}
