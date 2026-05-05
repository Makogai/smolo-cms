<?php

namespace Database\Seeders;

use App\Models\Isplata;
use App\Models\Korisnik;
use App\Models\Predmet;
use App\Models\StatusPredmeta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $imena = ['Marko', 'Ivan', 'Ana', 'Marija', 'Petar', 'Jovan', 'Mirsad', 'Amela', 'Ivana', 'Sanja',
            'Goran', 'Stefan', 'Milan', 'Mira', 'Nada', 'Jasna', 'Tarik', 'Edin', 'Selma', 'Adnan',
            'Vesna', 'Jelena', 'Aleksandar', 'Dragan', 'Nikola'];
        $prezimena = ['Marković', 'Ivanović', 'Petrović', 'Hodžić', 'Begović', 'Knežević', 'Babić',
            'Lukić', 'Tomić', 'Mujić', 'Suljić', 'Hasanović', 'Kovač', 'Pavlović', 'Tadić'];
        $opstine = ['Sarajevo Centar', 'Novo Sarajevo', 'Stari Grad', 'Banja Luka', 'Tuzla', 'Mostar',
            'Zenica', 'Bihać', 'Bijeljina', 'Trebinje'];
        $adrese = ['Maršala Tita', 'Branilaca grada', 'Zmaja od Bosne', 'Patriotske lige',
            'Hrasnička cesta', 'Branka Ćopića', 'Kralja Petra'];

        $statuses = StatusPredmeta::pluck('id', 'kod');

        $jmbgIndex = 0;
        for ($i = 0; $i < 25; $i++) {
            $jmbgIndex++;
            $jmbg = str_pad((string) (1000000000000 + $jmbgIndex + random_int(0, 99999)), 13, '0', STR_PAD_LEFT);
            $jmbg = substr($jmbg, 0, 13);

            $korisnik = Korisnik::create([
                'ime' => $imena[array_rand($imena)],
                'prezime' => $prezimena[array_rand($prezimena)],
                'jmbg' => $jmbg,
                'adresa' => $adrese[array_rand($adrese)] . ' ' . random_int(1, 120),
                'opstina' => $opstine[array_rand($opstine)],
                'status_korisnika' => random_int(0, 5) === 0 ? 'pasivan' : 'aktivan',
                'iznos_naknade' => 150.00,
            ]);

            $statusKod = ['otvoren', 'dopuna', 'odobren', 'odobren', 'odbijen'][array_rand(['otvoren', 'dopuna', 'odobren', 'odobren', 'odbijen'])];
            $predmet = Predmet::create([
                'korisnik_id' => $korisnik->id,
                'status_predmeta_id' => $statuses[$statusKod] ?? $statuses['otvoren'],
                'datum_podnosenja' => Carbon::now()->subDays(random_int(0, 200))->toDateString(),
                'napomena' => 'Demo predmet broj ' . ($i + 1),
            ]);

            if ($statusKod === 'odobren' && $korisnik->status_korisnika === 'aktivan') {
                $isplate = random_int(1, 4);
                for ($j = 0; $j < $isplate; $j++) {
                    Isplata::create([
                        'korisnik_id' => $korisnik->id,
                        'predmet_id' => $predmet->id,
                        'datum_isplate' => Carbon::now()->subMonths($j)->startOfMonth()->toDateString(),
                        'iznos' => 150.00,
                        'tip_isplate' => 'redovna',
                        'broj_spiska' => 'SP-' . now()->format('Y') . '-' . str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT),
                        'nacin_isplate' => random_int(0, 1) === 0 ? 'posta' : 'banka',
                    ]);
                }
            }
        }
    }
}
