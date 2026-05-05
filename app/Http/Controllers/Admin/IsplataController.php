<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIsplataRequest;
use App\Models\Isplata;
use App\Models\Korisnik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class IsplataController extends Controller
{
    public function index(Request $request): Response
    {
        $filters  = $request->only(['search', 'tip', 'nacin', 'from', 'to', 'korisnik_id']);
        $isplate  = $this->buildQuery($filters)
            ->with(['korisnik:id,ime,prezime,jmbg,opstina'])
            ->orderByDesc('datum_isplate')
            ->paginate(15)
            ->withQueryString();

        $totals = [
            'iznos' => (float) $this->buildQuery($filters)->sum('iznos'),
            'broj'  => $this->buildQuery($filters)->count(),
        ];

        return Inertia::render('isplate/Index', [
            'isplate' => $isplate,
            'filters' => $filters,
            'totals'  => $totals,
            'korisnici' => Korisnik::orderBy('prezime')->limit(200)->get(['id', 'ime', 'prezime', 'jmbg']),
        ]);
    }

    public function store(StoreIsplataRequest $request): RedirectResponse
    {
        Isplata::create($request->validated());

        return back()->with('toast', ['type' => 'success', 'message' => 'Isplata je zabilježena.']);
    }

    public function destroy(Isplata $isplata): RedirectResponse
    {
        $isplata->delete();

        return back()->with('toast', ['type' => 'success', 'message' => 'Isplata je obrisana.']);
    }

    public static function buildQuery(array $filters)
    {
        return Isplata::query()
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->whereHas('korisnik', function ($qq) use ($search) {
                    $qq->where('ime', 'like', "%{$search}%")
                        ->orWhere('prezime', 'like', "%{$search}%")
                        ->orWhere('jmbg', 'like', "%{$search}%");
                });
            })
            ->when($filters['tip'] ?? null, fn ($q, $tip) => $q->where('tip_isplate', $tip))
            ->when($filters['nacin'] ?? null, fn ($q, $nacin) => $q->where('nacin_isplate', $nacin))
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('datum_isplate', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('datum_isplate', '<=', $to))
            ->when($filters['korisnik_id'] ?? null, fn ($q, $id) => $q->where('korisnik_id', $id));
    }
}
