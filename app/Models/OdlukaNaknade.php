<?php

namespace App\Models;

use App\Concerns\LogsAudit;
use Illuminate\Database\Eloquent\Model;

class OdlukaNaknade extends Model
{
    use LogsAudit;

    protected $table = 'odluke_naknade';

    protected $fillable = [
        'broj_odluke',
        'datum_odluke',
        'iznos',
        'vazi_od',
        'opis',
        'created_by',
    ];

    protected $casts = [
        'datum_odluke' => 'date',
        'vazi_od'      => 'date',
        'iznos'        => 'decimal:2',
    ];
}
