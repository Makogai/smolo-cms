<?php

namespace App\Http\Controllers\Admin;

use App\Exports\IsplateExport;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentExportController extends Controller
{
    public function pdf(Request $request): Response
    {
        $filters = $request->only(['search', 'tip', 'nacin', 'from', 'to', 'korisnik_id']);

        $isplate = IsplataController::buildQuery($filters)
            ->with('korisnik:id,ime,prezime,jmbg,opstina')
            ->orderBy('datum_isplate')
            ->get();

        $total = (float) $isplate->sum('iznos');

        $pdf = Pdf::loadView('pdf.isplate', [
            'isplate' => $isplate,
            'total'   => $total,
            'filters' => $filters,
            'now'     => now(),
        ]);

        return $pdf->stream('isplate-' . now()->format('Y-m-d') . '.pdf');
    }

    public function txt(Request $request): StreamedResponse
    {
        $filters = $request->only(['search', 'tip', 'nacin', 'from', 'to', 'korisnik_id']);

        $filename = 'isplate-' . now()->format('Y-m-d') . '.txt';

        return response()->streamDownload(function () use ($filters) {
            $stream = fopen('php://output', 'w');

            IsplataController::buildQuery($filters)
                ->with('korisnik:id,ime,prezime,jmbg')
                ->orderBy('datum_isplate')
                ->chunk(500, function ($isplate) use ($stream) {
                    foreach ($isplate as $i) {
                        $jmbg   = $i->korisnik?->jmbg ?? '';
                        $name   = trim(($i->korisnik?->ime ?? '') . ' ' . ($i->korisnik?->prezime ?? ''));
                        $iznos  = number_format((float) $i->iznos, 2, '.', '');
                        $datum  = optional($i->datum_isplate)->format('Y-m-d') ?? '';

                        fwrite($stream, sprintf("%s|%s|%s|%s\r\n", $jmbg, $name, $iznos, $datum));
                    }
                });

            fclose($stream);
        }, $filename, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function excel(Request $request)
    {
        $filters  = $request->only(['search', 'tip', 'nacin', 'from', 'to', 'korisnik_id']);
        $filename = 'isplate-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new IsplateExport($filters), $filename);
    }
}
