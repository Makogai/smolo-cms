<?php

namespace App\Exports;

use App\Http\Controllers\Admin\IsplataController;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class IsplateExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(protected array $filters = []) {}

    public function query()
    {
        return IsplataController::buildQuery($this->filters)
            ->with('korisnik:id,ime,prezime,jmbg,opstina')
            ->orderBy('datum_isplate');
    }

    public function headings(): array
    {
        return ['Ime', 'Prezime', 'Općina', 'JMBG', 'Iznos (KM)'];
    }

    public function map($isplata): array
    {
        return [
            $isplata->korisnik?->ime,
            $isplata->korisnik?->prezime,
            $isplata->korisnik?->opstina,
            $isplata->korisnik?->jmbg,
            number_format((float) $isplata->iznos, 2, '.', ''),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
