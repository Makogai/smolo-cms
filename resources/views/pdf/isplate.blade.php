<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <title>Spisak isplata</title>
    <style>
        @page { margin: 30px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .muted { color: #6b7280; font-size: 10px; }
        .meta { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; text-transform: uppercase; font-size: 9px; letter-spacing: 0.04em; }
        tfoot td { font-weight: bold; border-top: 2px solid #111827; border-bottom: none; padding-top: 10px; }
        .right { text-align: right; }
        .small { font-size: 10px; }
        .header { display: flex; justify-content: space-between; align-items: flex-end; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>Spisak isplata</h1>
            <div class="muted">Generisano {{ $now->format('d.m.Y H:i') }}</div>
        </div>
        <div class="muted small">
            @if(!empty($filters['from']) || !empty($filters['to']))
                Period: {{ $filters['from'] ?? '...' }} – {{ $filters['to'] ?? '...' }}<br>
            @endif
            @if(!empty($filters['tip']))
                Tip: {{ $filters['tip'] }}<br>
            @endif
            Broj zapisa: {{ count($isplate) }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Datum</th>
                <th>Ime i prezime</th>
                <th>JMBG</th>
                <th>Općina</th>
                <th>Tip</th>
                <th>Način</th>
                <th class="right">Iznos (KM)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($isplate as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ optional($row->datum_isplate)->format('d.m.Y') }}</td>
                    <td>{{ trim(($row->korisnik->ime ?? '').' '.($row->korisnik->prezime ?? '')) }}</td>
                    <td>{{ $row->korisnik->jmbg ?? '' }}</td>
                    <td>{{ $row->korisnik->opstina ?? '' }}</td>
                    <td>{{ $row->tip_isplate }}</td>
                    <td>{{ $row->nacin_isplate }}</td>
                    <td class="right">{{ number_format((float) $row->iznos, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="right">UKUPNO:</td>
                <td class="right">{{ number_format($total, 2, ',', '.') }} KM</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
