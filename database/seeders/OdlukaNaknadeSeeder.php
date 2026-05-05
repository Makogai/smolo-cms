<?php

namespace Database\Seeders;

use App\Models\OdlukaNaknade;
use Illuminate\Database\Seeder;

class OdlukaNaknadeSeeder extends Seeder
{
    public function run(): void
    {
        OdlukaNaknade::firstOrCreate(
            ['broj_odluke' => 'ON-2026-001'],
            [
                'datum_odluke' => now()->startOfYear(),
                'iznos' => 150.00,
                'vazi_od' => now()->startOfYear(),
                'opis' => 'Inicijalni iznos starosne naknade za 2026. godinu.',
            ]
        );
    }
}
