<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKorisnikRequest;
use App\Http\Requests\UpdateKorisnikRequest;
use App\Models\Korisnik;
use App\Models\OdlukaNaknade;
use App\Models\StatusPredmeta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KorisnikController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'status', 'opstina']);

        $korisnici = Korisnik::query()
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('ime', 'like', "%{$search}%")
                        ->orWhere('prezime', 'like', "%{$search}%")
                        ->orWhere('jmbg', 'like', "%{$search}%")
                        ->orWhere('opstina', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status_korisnika', $status))
            ->when($filters['opstina'] ?? null, fn ($q, $opstina) => $q->where('opstina', $opstina))
            ->withCount('predmeti')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $opstine = Korisnik::query()
            ->whereNotNull('opstina')
            ->distinct()
            ->orderBy('opstina')
            ->pluck('opstina');

        return Inertia::render('korisnici/Index', [
            'korisnici' => $korisnici,
            'filters'   => $filters,
            'opstine'   => $opstine,
        ]);
    }

    public function store(StoreKorisnikRequest $request): RedirectResponse
    {
        $defaultIznos = OdlukaNaknade::orderByDesc('vazi_od')->value('iznos');

        $korisnik = Korisnik::create(array_merge(
            $request->validated(),
            ['iznos_naknade' => $request->validated()['iznos_naknade'] ?? $defaultIznos]
        ));

        return to_route('korisnici.show', $korisnik)
            ->with('toast', ['type' => 'success', 'message' => 'Korisnik je uspješno kreiran.']);
    }

    public function show(Korisnik $korisnik): Response
    {
        $korisnik->load([
            'predmeti.status',
            'predmeti.rjesenje',
            'isplate' => fn ($q) => $q->latest('datum_isplate'),
            'dokumenti',
        ]);

        return Inertia::render('korisnici/Show', [
            'korisnik' => $korisnik,
            'statuses' => StatusPredmeta::orderBy('redoslijed')->get(['id', 'kod', 'naziv', 'boja']),
        ]);
    }

    public function update(UpdateKorisnikRequest $request, Korisnik $korisnik): RedirectResponse
    {
        $korisnik->update($request->validated());

        return back()->with('toast', ['type' => 'success', 'message' => 'Korisnik je ažuriran.']);
    }

    public function destroy(Korisnik $korisnik): RedirectResponse
    {
        $korisnik->delete();

        return to_route('korisnici.index')
            ->with('toast', ['type' => 'success', 'message' => 'Korisnik je obrisan.']);
    }
}
