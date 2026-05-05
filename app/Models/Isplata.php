<?php

namespace App\Models;

use App\Concerns\LogsAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Isplata extends Model
{
    use LogsAudit, SoftDeletes;

    protected $table = 'isplate';

    protected $fillable = [
        'korisnik_id',
        'predmet_id',
        'datum_isplate',
        'iznos',
        'tip_isplate',
        'broj_spiska',
        'nacin_isplate',
        'created_by',
    ];

    protected $casts = [
        'datum_isplate' => 'date',
        'iznos'         => 'decimal:2',
    ];

    public function korisnik(): BelongsTo
    {
        return $this->belongsTo(Korisnik::class);
    }

    public function predmet(): BelongsTo
    {
        return $this->belongsTo(Predmet::class);
    }
}
