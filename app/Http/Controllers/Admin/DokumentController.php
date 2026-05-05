<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDokumentRequest;
use App\Models\Dokument;
use App\Models\Predmet;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumentController extends Controller
{
    public function generateForPost(Predmet $predmet): RedirectResponse
    {
        $predmet->load(['korisnik', 'status']);

        $filename = sprintf('predmet-%d-posta-%s.pdf', $predmet->id, now()->format('Ymd-His'));
        $path = "dokumenta/{$predmet->id}/{$filename}";

        $pdf = Pdf::loadView('pdf.predmet-posta', [
            'predmet' => $predmet,
            'korisnik' => $predmet->korisnik,
            'status' => $predmet->status,
            'datum' => now(),
        ]);

        Storage::disk('public')->put($path, $pdf->output());

        Dokument::create([
            'predmet_id'    => $predmet->id,
            'korisnik_id'   => $predmet->korisnik_id,
            'tip_dokumenta' => 'uvjerenje',
            'naziv_fajla'   => $filename,
            'putanja'       => $path,
            'mime_type'     => 'application/pdf',
            'velicina'      => Storage::disk('public')->size($path),
            'datum_uploada' => now()->toDateString(),
        ]);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Generisan je pojedinačni dokument za poštu.',
        ]);
    }

    public function store(StoreDokumentRequest $request, Predmet $predmet): RedirectResponse
    {
        $file     = $request->file('file');
        $putanja  = $file->store("dokumenta/{$predmet->id}", 'public');
        $original = $file->getClientOriginalName();

        Dokument::create([
            'predmet_id'    => $predmet->id,
            'korisnik_id'   => $predmet->korisnik_id,
            'tip_dokumenta' => $request->validated('tip_dokumenta'),
            'naziv_fajla'   => $original,
            'putanja'       => $putanja,
            'mime_type'     => $file->getMimeType(),
            'velicina'      => $file->getSize(),
            'datum_uploada' => now()->toDateString(),
        ]);

        return back()->with('toast', ['type' => 'success', 'message' => 'Dokument je uploadovan.']);
    }

    public function download(Dokument $dokument): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($dokument->putanja), 404);

        return Storage::disk('public')->download($dokument->putanja, $dokument->naziv_fajla);
    }

    public function destroy(Dokument $dokument): RedirectResponse
    {
        if ($dokument->putanja) {
            Storage::disk('public')->delete($dokument->putanja);
        }

        $dokument->delete();

        return back()->with('toast', ['type' => 'success', 'message' => 'Dokument je obrisan.']);
    }
}
