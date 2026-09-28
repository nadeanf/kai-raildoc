<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; border: 1px solid #000; margin-bottom: 6px;">
    {{-- Baris 1-2: logo + perusahaan + Nomor/Tanggal --}}
    <tr>
        <td width="15%" rowspan="2" align="center" valign="middle" style="border: 1px solid #000; padding: 4px 3px; height: 44px;">
            @if (file_exists(public_path('images/kai-logo.png')))
                <img src="{{ public_path('images/kai-logo.png') }}" alt="KAI" width="78" style="width: 78px; height: auto;">
            @else
                <div style="font-size: 26px; font-weight: 700; letter-spacing: -1px; line-height: 1;">
                    <span style="color: #1d4f91;">K</span><span style="color: #f36c21;">A</span><span style="color: #1d4f91;">I</span>
                </div>
                <div style="height: 3px; width: 60px; background: #f36c21; margin: 3px auto 0;"></div>
            @endif
        </td>
        <td width="53%" rowspan="2" align="center" valign="middle" style="border: 1px solid #000; padding: 4px 8px; height: 44px;">
            <div style="font-size: 13.5px; font-weight: 700; line-height: 1.25;">{{ $company }}</div>
            <div style="font-size: 13.5px; font-weight: 700; line-height: 1.25; margin-top: 1px;">{{ $unit }}</div>
        </td>
        <td width="10%" style="border: 1px solid #000; padding: 3px 6px; font-size: 11px; height: 22px;">Nomor</td>
        <td width="22%" style="border: 1px solid #000; padding: 3px 6px; font-size: 11px; height: 22px;">{{ $nomorFormulir }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 11px; height: 22px;">Tanggal</td>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 11px; height: 22px;">{{ $formTanggal }}</td>
    </tr>

    {{-- Baris 3-4: badge + judul + Versi/Halaman --}}
    <tr>
        <td rowspan="2" align="center" valign="middle" style="border: 1px solid #000; padding: 4px 8px; height: 44px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse;">
                <tr>
                    <td align="center" style="border: 2.5px solid {{ $badge->color() }}; color: {{ $badge->color() }}; font-size: 14px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 3px 4px;">
                        {{ strtoupper($badge->value) }}
                    </td>
                </tr>
            </table>
        </td>
        <td rowspan="2" align="center" valign="middle" style="border: 1px solid #000; padding: 4px 8px; height: 44px;">
            <div style="font-size: 13.5px; font-weight: 700; text-transform: uppercase; line-height: 1.25;">{!! nl2br(e($formTitle)) !!}</div>
        </td>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 11px; height: 22px;">Versi</td>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 11px; height: 22px;">{{ $formVersi }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 11px; height: 22px;">Halaman</td>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 11px; height: 22px;">1 dari 1</td>
    </tr>
</table>

<table width="280" cellpadding="0" cellspacing="0" style="border-collapse: collapse; margin: 6px 0 8px;">
    <tr>
        <td width="110" style="border: 1px solid #000; padding: 3px 6px; font-size: 10.5px;">No. Ref</td>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 10.5px;">: {{ $noRef ?? '____ / ____ / ____' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 10.5px;">Tanggal</td>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 10.5px;">: {{ $tanggalCetak ?? now()->translatedFormat('d F Y') }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 10.5px;">Business Area</td>
        <td style="border: 1px solid #000; padding: 3px 6px; font-size: 10.5px;">: {{ $businessArea ?? config('smd.business_area', 'B060 - Yogyakarta') }}</td>
    </tr>
</table>
