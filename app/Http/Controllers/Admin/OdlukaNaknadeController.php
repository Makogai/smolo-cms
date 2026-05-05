<?php

namespace App\Http\Controllers\Admin;

use App\Actions\ApplyOdlukaNaknadeAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOdlukaNaknadeRequest;
use App\Models\OdlukaNaknade;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class OdlukaNaknadeController extends Controller
{
    public function index(): Response
    {
        $odluke = OdlukaNaknade::query()
            ->orderByDesc('vazi_od')
            ->paginate(15);

        return Inertia::render('odluke-naknade/Index', [
            'odluke' => $odluke,
        ]);
    }

    public function store(StoreOdlukaNaknadeRequest $request, ApplyOdlukaNaknadeAction $action): RedirectResponse
    {
        $odluka = OdlukaNaknade::create($request->validated());

        $result = $action->execute($odluka);

        $msg = sprintf(
            'Odluka primijenjena. Aktivnih korisnika: %d, kreirano razlika: %d (ukupno %s KM).',
            $result['updated'],
            $result['razlike'],
            number_format($result['total_diff'], 2, ',', '.')
        );

        return back()->with('toast', ['type' => 'success', 'message' => $msg]);
    }
}
