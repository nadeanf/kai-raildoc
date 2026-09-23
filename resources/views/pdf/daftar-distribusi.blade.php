<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Formulir Daftar Distribusi Dokumen</title>
    <style>
        @page { margin: 14px 16px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        table { border-collapse: collapse; }
        .data { width: 100%; }
        .data th, .data td { border: 1px solid #000; padding: 3px 3px; font-size: 9.5px; vertical-align: middle; }
        .data th { background: #e5e5e5; text-align: center; font-weight: 700; line-height: 1.2; font-size: 10px; }
        .center { text-align: center; }
    </style>
</head>
<body>
    @include('pdf.partials.header', ['formTitle' => "FORMULIR\nDAFTAR DISTRIBUSI DOKUMEN"])

    <table class="data" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 12%;">Tanggal Distribusi</th>
                <th style="width: 18%;">Nama Informasi / Dokumen</th>
                <th style="width: 11%;">Jenis Informasi</th>
                <th style="width: 14%;">Pelaksana Distribusi</th>
                <th style="width: 15%;">Pihak Pengguna / Penerima</th>
                <th style="width: 14%;">Sarana / Media Distribusi</th>
                <th style="width: 16%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($distributions as $item)
                <tr>
                    <td class="center">{{ $item->tanggal?->translatedFormat('d F Y') }}</td>
                    <td>{{ $item->document?->nama }}</td>
                    <td class="center">{{ $item->jenis->value }}</td>
                    <td>{{ $item->pelaksana }}</td>
                    <td>{{ $item->penerima }}</td>
                    <td class="center">{{ $item->sarana->value }}</td>
                    <td>{{ $item->keterangan }}</td>
                </tr>
            @empty
                @for ($i = 0; $i < 12; $i++)
                    <tr>
                        <td style="height: 16px;">&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                @endfor
            @endforelse

            @if ($distributions->isNotEmpty() && $distributions->count() < 12)
                @for ($i = $distributions->count(); $i < 12; $i++)
                    <tr>
                        <td style="height: 16px;">&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                @endfor
            @endif
        </tbody>
    </table>
</body>
</html>
