<table class="header">
    <tr>
        <td class="logo-cell">
            <div class="kai-mark">
                <span class="kai-k">K</span><span class="kai-a">A</span><span class="kai-i">I</span>
            </div>
            <div class="swoosh"></div>
        </td>
        <td class="title-cell">
            <div class="company">{{ $company }}</div>
            <div class="unit">{{ $unit }}</div>
            <div class="form-title">{!! nl2br(e($formTitle)) !!}</div>
        </td>
        <td class="meta-cell">
            <table class="meta">
                <tr>
                    <td class="label">No. Dokumen</td>
                    <td>{{ $nomorFormulir }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal</td>
                    <td>{{ $formTanggal }}</td>
                </tr>
                <tr>
                    <td class="label">Versi</td>
                    <td>{{ $formVersi }}</td>
                </tr>
                <tr>
                    <td class="label">Halaman</td>
                    <td>1 dari 1</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<div class="badge">{{ $badge->value }}</div>

<table class="ref">
    <tr>
        <td style="width: 110px;">No. Ref</td>
        <td class="dots">: ........</td>
    </tr>
    <tr>
        <td>Tanggal</td>
        <td class="dots">: ........</td>
    </tr>
    <tr>
        <td>Business Area</td>
        <td class="dots">: ........</td>
    </tr>
</table>
