<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'auditable_type',
        'auditable_id',
        'old_values',
        'new_values',
        'ip',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getAuditableLabelAttribute(): string
    {
        return match ($this->auditable_type) {
            Korisnik::class      => 'Korisnik',
            Predmet::class       => 'Predmet',
            Dokument::class      => 'Dokument',
            Rjesenje::class      => 'Rješenje',
            Isplata::class       => 'Isplata',
            OdlukaNaknade::class => 'Odluka naknade',
            default              => class_basename($this->auditable_type),
        };
    }
}
