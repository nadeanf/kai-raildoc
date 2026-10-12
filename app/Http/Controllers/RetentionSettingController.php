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

        $import = new RetentionSettingsImport;

        Excel::import($import, $request->file('file'));

        $failures = $import->failureMessages();
        $imported = $import->imported;

        if ($imported === 0 && $failures !== []) {
            return redirect()
                ->route('pengaturan.index')
                ->withErrors(['file' => $failures]);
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
