<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StatusPredmetaSeeder::class,
            AdminUserSeeder::class,
            OdlukaNaknadeSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
