<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="UTF-8">
    <title>Dokument za poštu - Predmet #{{ $predmet->id }}</title>
    <style>
        @page { margin: 36px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .section { margin-bottom: 16px; }
        .label { color: #4b5563; width: 180px; display: inline-block; }
        .box { border: 1px solid #d1d5db; border-radius: 6px; padding: 10px; margin-top: 8px; }
        .muted { color: #6b7280; font-size: 11px; }
        .signatures { margin-top: 50px; display: flex; justify-content: space-between; }
        .sign { width: 40%; border-top: 1px solid #111827; text-align: center; padding-top: 6px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Poštanska dostava - predmet #{{ $predmet->id }}</h1>
        <div class="muted">Datum generisanja: {{ $datum->format('d.m.Y H:i') }}</div>
    </div>

    <div class="section">
        <strong>Podaci primaoca</strong>
        <div class="box">
            <div><span class="label">Ime i prezime:</span> {{ $korisnik->ime }} {{ $korisnik->prezime }}</div>
            <div><span class="label">JMBG:</span> {{ $korisnik->jmbg }}</div>
            <div><span class="label">Adresa:</span> {{ $korisnik->adresa ?? '-' }}</div>
            <div><span class="label">Općina:</span> {{ $korisnik->opstina ?? '-' }}</div>
        </div>
    </div>

    <div class="section">
        <strong>Podaci predmeta</strong>
        <div class="box">
            <div><span class="label">Broj predmeta:</span> #{{ $predmet->id }}</div>
            <div><span class="label">Datum podnošenja:</span> {{ optional($predmet->datum_podnosenja)->format('d.m.Y') }}</div>
            <div><span class="label">Status:</span> {{ $status?->naziv ?? '-' }}</div>
            <div><span class="label">Napomena:</span> {{ $predmet->napomena ?? '-' }}</div>
        </div>
    </div>

    <div class="section">
        <strong>Napomena za poštu</strong>
        <div class="box">
            Ovaj dokument je generisan za individualnu poštansku dostavu vezanu za predmet #{{ $predmet->id }}.
            U slučaju neuspješne dostave, vratiti dokument pošiljaocu uz napomenu razloga.
        </div>
    </div>

    <div class="signatures">
        <div class="sign">Službenik / pošiljalac</div>
        <div class="sign">Pošta / prijem</div>
    </div>
</body>
</html>
