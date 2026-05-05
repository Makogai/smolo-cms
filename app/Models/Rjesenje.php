<?php

namespace App\Models;

use App\Concerns\LogsAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rjesenje extends Model
{
    use LogsAudit, SoftDeletes;

    protected $table = 'rjesenja';

    protected $fillable = [
        'predmet_id',
        'broj_rjesenja',
        'tip',
        'datum_donosenja',
        'datum_vazenja',
        'obrazlozenje',
        'dokument_id',
        'created_by',
    ];

    protected $casts = [
        'datum_donosenja' => 'date',
        'datum_vazenja'   => 'date',
    ];

    public function predmet(): BelongsTo
    {
        return $this->belongsTo(Predmet::class);
    }

    public function dokument(): BelongsTo
    {
        return $this->belongsTo(Dokument::class);
    }
}
