<?php

namespace App\Models;

use App\Concerns\LogsAudit;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Dokument extends Model
{
    use LogsAudit, SoftDeletes;

    protected $table = 'dokumenta';

    protected $fillable = [
        'predmet_id',
        'korisnik_id',
        'tip_dokumenta',
        'naziv_fajla',
        'putanja',
        'mime_type',
        'velicina',
        'datum_uploada',
        'created_by',
    ];

    protected $casts = [
        'datum_uploada' => 'date',
        'velicina'      => 'integer',
    ];

    protected $appends = ['url'];

    public function predmet(): BelongsTo
    {
        return $this->belongsTo(Predmet::class);
    }

    public function korisnik(): BelongsTo
    {
        return $this->belongsTo(Korisnik::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->putanja) {
                return null;
            }

            return Storage::disk('public')->url($this->putanja);
        });
    }
}
