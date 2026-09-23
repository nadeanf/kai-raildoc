<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Formulir Daftar Dokumen</title>
    <style>
        @page { margin: 14px 16px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        table { border-collapse: collapse; }
        .data { width: 100%; }
        .data th, .data td { border: 1px solid #000; padding: 3px 4px; font-size: 9.5px; vertical-align: middle; }
        .data th { background: #e5e5e5; text-align: center; font-weight: 700; font-size: 10px; }
        .center { text-align: center; }
    </style>
</head>
<body>
    @include('pdf.partials.header', ['formTitle' => "FORMULIR\nDAFTAR DOKUMEN"])

    <table class="data" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 13%;">Nomor Dokumen</th>
                <th style="width: 18%;">Nama Dokumen</th>
                <th style="width: 11%;">Kategori Dokumen</th>
                <th style="width: 10%;">Jenis Dokumen</th>
                <th style="width: 8%;">Klasifikasi</th>
                <th style="width: 6%;">Versi</th>
                <th style="width: 10%;">Tanggal Rilis</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 12%;">Masa Retensi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($documents as $index => $document)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $document->nomor }}</td>
                    <td>{{ $document->nama }}</td>
                    <td class="center">{{ $document->kategori->value }}</td>
                    <td class="center">{{ $document->jenis->value }}</td>
                    <td class="center">{{ $document->klasifikasi }}</td>
                    <td class="center">{{ $document->versi }}</td>
                    <td class="center">{{ $document->tanggal_rilis?->translatedFormat('d F Y') }}</td>
                    <td class="center">{{ $document->status->value }}</td>
                    <td class="center">{{ $document->masa_retensi }}</td>
                </tr>
            @empty
                @for ($i = 0; $i < 8; $i++)
                    <tr>
                        @for ($j = 0; $j < 10; $j++)
                            <td style="height: 20px;">&nbsp;</td>
                        @endfor
                    </tr>
                @endfor
            @endforelse
        </tbody>
    </table>
</body>
</html>
