<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRjesenjeRequest;
use App\Models\Dokument;
use App\Models\Predmet;
use App\Models\Rjesenje;
use App\Models\StatusPredmeta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class RjesenjeController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'tip']);

        $rjesenja = Rjesenje::query()
            ->with(['predmet.korisnik:id,ime,prezime,jmbg', 'dokument'])
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where('broj_rjesenja', 'like', "%{$search}%")
                    ->orWhereHas('predmet.korisnik', function ($qq) use ($search) {
                        $qq->where('ime', 'like', "%{$search}%")
                            ->orWhere('prezime', 'like', "%{$search}%")
                            ->orWhere('jmbg', 'like', "%{$search}%");
                    });
            })
            ->when($filters['tip'] ?? null, fn ($q, $tip) => $q->where('tip', $tip))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('rjesenja/Index', [
            'rjesenja' => $rjesenja,
            'filters'  => $filters,
        ]);
    }

    public function store(StoreRjesenjeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            $predmet = Predmet::with('korisnik')->findOrFail($data['predmet_id']);

            $rjesenje = Rjesenje::create($data);

            $newStatusKod = $rjesenje->tip === 'odobreno'
                ? StatusPredmeta::KOD_ODOBREN
                : StatusPredmeta::KOD_ODBIJEN;

            $statusId = StatusPredmeta::idByKod($newStatusKod);
            if ($statusId) {
                $predmet->update(['status_predmeta_id' => $statusId]);
            }

            $pdf  = Pdf::loadView('pdf.rjesenje', [
                'rjesenje' => $rjesenje->fresh(['predmet.korisnik']),
            ]);
            $name = 'rjesenje-' . str_replace(['/', '\\', ' '], '-', $rjesenje->broj_rjesenja) . '.pdf';
            $path = "dokumenta/{$predmet->id}/{$name}";
            Storage::disk('public')->put($path, $pdf->output());

            $dokument = Dokument::create([
                'predmet_id'    => $predmet->id,
                'korisnik_id'   => $predmet->korisnik_id,
                'tip_dokumenta' => 'rjesenje',
                'naziv_fajla'   => $name,
                'putanja'       => $path,
                'mime_type'     => 'application/pdf',
                'velicina'      => Storage::disk('public')->size($path),
                'datum_uploada' => now()->toDateString(),
            ]);

            $rjesenje->update(['dokument_id' => $dokument->id]);
        });

        return back()->with('toast', ['type' => 'success', 'message' => 'Rješenje je donijeto i predmet je ažuriran.']);
    }

    public function show(Rjesenje $rjesenje): \Symfony\Component\HttpFoundation\Response
    {
        if ($rjesenje->dokument && Storage::disk('public')->exists($rjesenje->dokument->putanja)) {
            return response()->file(Storage::disk('public')->path($rjesenje->dokument->putanja));
        }

        $pdf = Pdf::loadView('pdf.rjesenje', [
            'rjesenje' => $rjesenje->load('predmet.korisnik'),
        ]);

        return $pdf->stream("rjesenje-{$rjesenje->broj_rjesenja}.pdf");
    }

    public function destroy(Rjesenje $rjesenje): RedirectResponse
    {
        $rjesenje->delete();

        return back()->with('toast', ['type' => 'success', 'message' => 'Rješenje je obrisano.']);
    }
}
