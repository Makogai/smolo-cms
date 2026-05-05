<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusPredmetaSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['kod' => 'otvoren', 'naziv' => 'Otvoren',  'boja' => 'gray',   'redoslijed' => 1],
            ['kod' => 'dopuna',  'naziv' => 'Dopuna',   'boja' => 'yellow', 'redoslijed' => 2],
            ['kod' => 'odobren', 'naziv' => 'Odobren',  'boja' => 'green',  'redoslijed' => 3],
            ['kod' => 'odbijen', 'naziv' => 'Odbijen',  'boja' => 'red',    'redoslijed' => 4],
            ['kod' => 'pasivan', 'naziv' => 'Pasivan',  'boja' => 'slate',  'redoslijed' => 5],
        ];

        foreach ($statuses as $row) {
            DB::table('status_predmeta')->updateOrInsert(
                ['kod' => $row['kod']],
                array_merge($row, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
