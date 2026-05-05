<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <title>Rješenje {{ $rjesenje->broj_rjesenja }}</title>
    <style>
        @page { margin: 40px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h1 { margin: 0; font-size: 16px; letter-spacing: 0.06em; text-transform: uppercase; }
        .header .sub { font-size: 10px; color: #6b7280; }
        .meta { width: 100%; margin: 16px 0 24px; border-collapse: collapse; }
        .meta td { padding: 4px 6px; }
        .meta td.label { width: 30%; color: #4b5563; }
        h2 { font-size: 13px; margin: 24px 0 8px; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px; }
        .footer { margin-top: 60px; display: flex; justify-content: space-between; }
        .signature { width: 40%; border-top: 1px solid #111827; padding-top: 6px; text-align: center; font-size: 11px; }
        .approved { color: #047857; font-weight: bold; }
        .rejected { color: #b91c1c; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rješenje br. {{ $rjesenje->broj_rjesenja }}</h1>
        <div class="sub">Predmet br. {{ $rjesenje->predmet_id }} &middot; {{ optional($rjesenje->datum_donosenja)->format('d.m.Y') }}</div>
    </div>

    <h2>Podaci o korisniku</h2>
    <table class="meta">
        <tr><td class="label">Ime i prezime:</td><td>{{ trim(($rjesenje->predmet->korisnik->ime ?? '').' '.($rjesenje->predmet->korisnik->prezime ?? '')) }}</td></tr>
        <tr><td class="label">JMBG:</td><td>{{ $rjesenje->predmet->korisnik->jmbg ?? '' }}</td></tr>
        <tr><td class="label">Adresa:</td><td>{{ $rjesenje->predmet->korisnik->adresa ?? '' }}</td></tr>
        <tr><td class="label">Općina:</td><td>{{ $rjesenje->predmet->korisnik->opstina ?? '' }}</td></tr>
    </table>

    <h2>Odluka</h2>
    <p>
        Po podnesenom zahtjevu, predmet broj <strong>{{ $rjesenje->predmet_id }}</strong> je
        @if($rjesenje->tip === 'odobreno')
            <span class="approved">ODOBREN</span>.
        @else
            <span class="rejected">ODBIJEN</span>.
        @endif
    </p>

    @if($rjesenje->datum_vazenja)
        <p>Rješenje važi do: <strong>{{ optional($rjesenje->datum_vazenja)->format('d.m.Y') }}</strong>.</p>
    @endif

    <h2>Obrazloženje</h2>
    <p>{!! nl2br(e($rjesenje->obrazlozenje)) !!}</p>

    <div class="footer">
        <div class="signature">Podnositelj zahtjeva</div>
        <div class="signature">Ovlašteno službeno lice</div>
    </div>
</body>
</html>
