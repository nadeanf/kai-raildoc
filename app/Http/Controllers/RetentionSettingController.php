<?php

namespace App\Http\Controllers;

use App\Enums\KategoriDokumen;
use App\Exports\RetentionSettingImportTemplateExport;
use App\Imports\RetentionSettingsImport;
use App\Models\RetentionSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RetentionSettingController extends Controller
{
    public function index(): Response
    {
        $settings = RetentionSetting::query()
            ->orderBy('kategori')
            ->orderByRaw('klasifikasi IS NOT NULL, klasifikasi ASC')
            ->get()
            ->map(fn (RetentionSetting $item) => [
                'id' => $item->id,
                'kategori' => $item->kategori,
                'klasifikasi' => $item->klasifikasi,
                'tahun' => $item->tahun,
                'masa_retensi' => $item->tahun.' Tahun',
                'tahun_inaktif' => $item->tahun_inaktif ?? 2,
                'masa_retensi_inaktif' => ($item->tahun_inaktif ?? 2).' Tahun',
                'keterangan' => $item->keterangan,
                'is_default' => empty($item->klasifikasi),
            ]);

        return Inertia::render('Pengaturan', [
            'settings' => $settings,
            'categories' => KategoriDokumen::values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kategori' => ['required', Rule::enum(KategoriDokumen::class)],
            'klasifikasi' => ['nullable', 'string', 'max:150'],
            'tahun' => ['required', 'integer', 'min:1', 'max:100'],
            'tahun_inaktif' => ['required', 'integer', 'min:1', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        RetentionSetting::query()->create($data);

        return redirect()->route('pengaturan.index')->with('success', 'Aturan retensi berhasil ditambahkan.');
    }

    public function update(Request $request, RetentionSetting $setting): RedirectResponse
    {
        $data = $request->validate([
            'kategori' => ['required', Rule::enum(KategoriDokumen::class)],
            'klasifikasi' => ['nullable', 'string', 'max:150'],
            'tahun' => ['required', 'integer', 'min:1', 'max:100'],
            'tahun_inaktif' => ['required', 'integer', 'min:1', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $setting->update($data);

        return redirect()->route('pengaturan.index')->with('success', 'Pengaturan retensi berhasil diperbarui.');
    }

    public function destroy(RetentionSetting $setting): RedirectResponse
    {
        if (empty($setting->klasifikasi)) {
            return redirect()->route('pengaturan.index')->withErrors(['error' => 'Aturan retensi utama kategori tidak dapat dihapus.']);
        }

        $setting->delete();

        return redirect()->route('pengaturan.index')->with('success', 'Aturan retensi khusus berhasil dihapus.');
    }

    public function template(): BinaryFileResponse
    {
        return Excel::download(
            new RetentionSettingImportTemplateExport,
            'template-import-pengaturan-retensi.xlsx'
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
                ->route('pengaturan.index')
                ->withErrors(['file' => 'File tidak dapat dibaca. Pastikan file Excel valid dan tidak rusak.']);
        }

        $disallowed = ['nomor', 'nama', 'lingkup', 'nama_dokumen', 'pelaksana', 'penerima', 'sarana'];
        $hasDisallowed = array_intersect($disallowed, $firstSheetHeadings) !== [];

        $hasKategori = in_array('kategori', $firstSheetHeadings, true);
        $hasMasaRetensi = in_array('masa_retensi', $firstSheetHeadings, true)
            || in_array('tahun', $firstSheetHeadings, true)
            || in_array('masa_retensi_tahun', $firstSheetHeadings, true);

        if ($hasDisallowed || ! $hasKategori || ! $hasMasaRetensi) {
            return redirect()
                ->route('pengaturan.index')
                ->withErrors(['file' => 'Format file tidak sesuai. Pastikan menggunakan Template Pengaturan Masa Retensi yang diunduh dari menu ini.']);
        }

        $import = new RetentionSettingsImport;

        Excel::import($import, $request->file('file'));

        $failures = $import->failureMessages();
        $imported = $import->imported;

        if ($imported === 0) {
            $errorMsg = $failures !== []
                ? implode(' | ', array_slice($failures, 0, 5))
                : 'Tidak ada data aturan retensi yang berhasil diimpor. Pastikan file berisi data dan bukan hanya baris contoh template.';

            return redirect()
                ->route('pengaturan.index')
                ->withErrors(['file' => $errorMsg]);
        }

        $message = $imported.' aturan retensi berhasil diimpor.';

        if ($failures !== []) {
            $message .= ' Sebagian baris gagal: '.implode(' | ', array_slice($failures, 0, 5));
        }

        return redirect()
            ->route('pengaturan.index')
            ->with('success', $message);
    }
}
