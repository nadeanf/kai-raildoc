<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Formulir Daftar Dokumen</title>
    <style>
        @page { margin: 16px 18px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        table { border-collapse: collapse; width: 100%; }
        .header { border: 1px solid #111; margin-bottom: 8px; }
        .header td { border: 1px solid #111; vertical-align: middle; }
        .logo-cell { width: 16%; text-align: center; padding: 8px 6px; }
        .kai-mark { font-size: 26px; font-weight: 700; letter-spacing: -1px; line-height: 1; }
        .kai-k, .kai-i { color: #1d4f91; }
        .kai-a { color: #f36c21; }
        .swoosh { height: 4px; background: #f36c21; margin: 4px auto 0; width: 68px; }
        .title-cell { width: 52%; text-align: center; padding: 6px 10px; }
        .company { font-size: 13px; font-weight: 700; }
        .unit { font-size: 12px; font-weight: 700; margin-top: 2px; }
        .form-title { margin-top: 8px; font-size: 13px; font-weight: 700; text-transform: uppercase; }
        .meta-cell { width: 32%; padding: 0; }
        .meta td { border: 1px solid #111; padding: 4px 8px; font-size: 10px; }
        .meta td.label { width: 36%; }
        .badge {
            display: inline-block;
            border: 2px solid {{ $badge->color() }};
            color: {{ $badge->color() }};
            font-weight: 700;
            font-size: 11px;
            padding: 3px 12px;
            text-transform: uppercase;
            margin: 8px 0 8px;
        }
        .ref { width: 260px; margin-bottom: 8px; }
        .ref td { border: 1px solid #111; padding: 4px 8px; font-size: 10px; }
        .data th, .data td { border: 1px solid #111; padding: 5px 4px; font-size: 8.5px; vertical-align: top; }
        .data th { background: #f3f3f3; text-align: center; font-weight: 700; }
        .center { text-align: center; }
    </style>
</head>
<body>
    @include('pdf.partials.header', ['formTitle' => "FORMULIR\nDAFTAR DOKUMEN"])

    <table class="data">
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
                            <td style="height: 22px;"></td>
                        @endfor
                    </tr>
                @endfor
            @endforelse
        </tbody>
    </table>
</body>
</html>
