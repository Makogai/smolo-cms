<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePredmetRequest;
use App\Http\Requests\UpdatePredmetRequest;
use App\Http\Requests\UpdatePredmetStatusRequest;
use App\Models\Korisnik;
use App\Models\Predmet;
use App\Models\StatusPredmeta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PredmetController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'status_id', 'from', 'to']);

        $predmeti = Predmet::query()
            ->with(['korisnik:id,ime,prezime,jmbg,opstina', 'status:id,kod,naziv,boja'])
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->whereHas('korisnik', function ($qq) use ($search) {
                    $qq->where('ime', 'like', "%{$search}%")
                        ->orWhere('prezime', 'like', "%{$search}%")
                        ->orWhere('jmbg', 'like', "%{$search}%");
                })->orWhere('id', $search);
            })
            ->when($filters['status_id'] ?? null, fn ($q, $id) => $q->where('status_predmeta_id', $id))
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('datum_podnosenja', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('datum_podnosenja', '<=', $to))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('predmeti/Index', [
            'predmeti' => $predmeti,
            'filters'  => $filters,
            'statuses' => StatusPredmeta::orderBy('redoslijed')->get(['id', 'kod', 'naziv', 'boja']),
            'korisnici' => Korisnik::orderBy('prezime')->limit(250)->get(['id', 'ime', 'prezime', 'jmbg']),
        ]);
    }

    public function store(StorePredmetRequest $request): RedirectResponse
    {
        $predmet = Predmet::create($request->validated());

        return to_route('predmeti.show', $predmet)
            ->with('toast', ['type' => 'success', 'message' => 'Predmet je kreiran.']);
    }

    public function show(Predmet $predmet): Response
    {
        $predmet->load([
            'korisnik',
            'status',
            'dokumenti',
            'rjesenje.dokument',
            'isplate' => fn ($q) => $q->latest('datum_isplate'),
        ]);

        return Inertia::render('predmeti/Show', [
            'predmet'  => $predmet,
            'statuses' => StatusPredmeta::orderBy('redoslijed')->get(['id', 'kod', 'naziv', 'boja']),
            'korisnik_options' => Korisnik::orderBy('prezime')->limit(50)->get(['id', 'ime', 'prezime', 'jmbg']),
        ]);
    }

    public function update(UpdatePredmetRequest $request, Predmet $predmet): RedirectResponse
    {
        $predmet->update($request->validated());

        return back()->with('toast', ['type' => 'success', 'message' => 'Predmet je ažuriran.']);
    }

    public function updateStatus(UpdatePredmetStatusRequest $request, Predmet $predmet): RedirectResponse
    {
        $predmet->update(['status_predmeta_id' => $request->validated('status_predmeta_id')]);

        return back()->with('toast', ['type' => 'success', 'message' => 'Status predmeta je promijenjen.']);
    }

    public function destroy(Predmet $predmet): RedirectResponse
    {
        $predmet->delete();

        return to_route('predmeti.index')
            ->with('toast', ['type' => 'success', 'message' => 'Predmet je obrisan.']);
    }
}
