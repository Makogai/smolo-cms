<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Isplata;
use App\Models\Korisnik;
use App\Models\Predmet;
use App\Models\StatusPredmeta;
use Carbon\CarbonImmutable;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $statuses = StatusPredmeta::pluck('id', 'kod');
        $start    = CarbonImmutable::now()->startOfMonth();
        $end      = CarbonImmutable::now()->endOfMonth();

        $stats = [
            'aktivni_korisnici'    => Korisnik::aktivni()->count(),
            'ukupno_korisnika'     => Korisnik::count(),
            'otvoreni_predmeti'    => Predmet::where('status_predmeta_id', $statuses[StatusPredmeta::KOD_OTVOREN] ?? 0)->count(),
            'odobreni_ovog_mjeseca' => Predmet::where('status_predmeta_id', $statuses[StatusPredmeta::KOD_ODOBREN] ?? 0)
                ->whereBetween('updated_at', [$start, $end])
                ->count(),
            'ukupno_isplaceno'     => (float) Isplata::sum('iznos'),
            'isplaceno_ovog_mjeseca' => (float) Isplata::whereBetween('datum_isplate', [$start, $end])->sum('iznos'),
        ];

        $recentPredmeti = Predmet::with(['korisnik:id,ime,prezime,jmbg', 'status:id,kod,naziv,boja'])
            ->latest()
            ->take(8)
            ->get();

        $recentAudit = AuditLog::with('author:id,name,email')
            ->latest('created_at')
            ->take(10)
            ->get()
            ->map(fn ($log) => [
                'id'         => $log->id,
                'action'     => $log->action,
                'auditable'  => $log->auditable_label,
                'auditable_id' => $log->auditable_id,
                'author'     => $log->author?->name ?? 'Sistem',
                'created_at' => $log->created_at?->toDateTimeString(),
            ]);

        return Inertia::render('Dashboard', [
            'stats'         => $stats,
            'recentPredmeti' => $recentPredmeti,
            'recentAudit'   => $recentAudit,
        ]);
    }
}
