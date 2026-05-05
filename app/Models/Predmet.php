<?php

namespace App\Models;

use App\Concerns\LogsAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Predmet extends Model
{
    use LogsAudit, SoftDeletes;

    protected $table = 'predmeti';

    protected $fillable = [
        'korisnik_id',
        'status_predmeta_id',
        'datum_podnosenja',
        'napomena',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'datum_podnosenja' => 'date',
    ];

    public function korisnik(): BelongsTo
    {
        return $this->belongsTo(Korisnik::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(StatusPredmeta::class, 'status_predmeta_id');
    }

    public function dokumenti(): HasMany
    {
        return $this->hasMany(Dokument::class);
    }

    public function isplate(): HasMany
    {
        return $this->hasMany(Isplata::class);
    }

    public function rjesenje(): HasOne
    {
        return $this->hasOne(Rjesenje::class);
    }
}
