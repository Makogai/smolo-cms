<?php

namespace App\Actions;

use App\Models\Isplata;
use App\Models\Korisnik;
use App\Models\OdlukaNaknade;
use App\Models\Predmet;
use App\Models\StatusPredmeta;
use Illuminate\Support\Facades\DB;

class ApplyOdlukaNaknadeAction
{
    /**
     * Apply a freshly-created OdlukaNaknade:
     *  - update iznos_naknade for all active korisnici
     *  - if there's at least one approved predmet, log a "razlika" Isplata for the difference
     *
     * @return array{updated:int, razlike:int, total_diff:float}
     */
    public function execute(OdlukaNaknade $odluka): array
    {
        $odobrenStatusId = StatusPredmeta::idByKod(StatusPredmeta::KOD_ODOBREN);

        return DB::transaction(function () use ($odluka, $odobrenStatusId) {
            $updated   = 0;
            $razlike   = 0;
            $totalDiff = 0.0;

            Korisnik::aktivni()
                ->chunkById(200, function ($korisnici) use ($odluka, $odobrenStatusId, &$updated, &$razlike, &$totalDiff) {
                    foreach ($korisnici as $korisnik) {
                        $oldIznos = (float) ($korisnik->iznos_naknade ?? 0);
                        $newIznos = (float) $odluka->iznos;
                        $diff     = round($newIznos - $oldIznos, 2);

                        $korisnik->update(['iznos_naknade' => $newIznos]);
                        $updated++;

                        if ($odobrenStatusId && abs($diff) > 0.0001) {
                            $approvedPredmet = Predmet::where('korisnik_id', $korisnik->id)
                                ->where('status_predmeta_id', $odobrenStatusId)
                                ->latest('id')
                                ->first();

                            if ($approvedPredmet) {
                                Isplata::create([
                                    'korisnik_id'   => $korisnik->id,
                                    'predmet_id'    => $approvedPredmet->id,
                                    'datum_isplate' => $odluka->vazi_od,
                                    'iznos'         => $diff,
                                    'tip_isplate'   => 'razlika',
                                    'broj_spiska'   => 'RAZL-' . $odluka->broj_odluke,
                                    'nacin_isplate' => 'banka',
                                ]);

                                $razlike++;
                                $totalDiff += $diff;
                            }
                        }
                    }
                });

            return [
                'updated'    => $updated,
                'razlike'    => $razlike,
                'total_diff' => round($totalDiff, 2),
            ];
        });
    }
}
