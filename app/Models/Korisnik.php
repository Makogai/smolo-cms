<?php

namespace App\Models;

use App\Concerns\LogsAudit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Korisnik extends Model
{
    use LogsAudit, SoftDeletes;

    protected $table = 'korisnici';

    protected $fillable = [
        'ime',
        'prezime',
        'jmbg',
        'adresa',
        'opstina',
        'status_korisnika',
        'iznos_naknade',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'iznos_naknade' => 'decimal:2',
    ];

    public function setJmbgAttribute(?string $value): void
    {
        $this->attributes['jmbg'] = $value === null ? null : preg_replace('/\D/', '', $value);
    }

    public function getPunoImeAttribute(): string
    {
        return trim(($this->ime ?? '') . ' ' . ($this->prezime ?? ''));
    }

    public function predmeti(): HasMany
    {
        return $this->hasMany(Predmet::class);
    }

    public function dokumenti(): HasMany
    {
        return $this->hasMany(Dokument::class);
    }

    public function isplate(): HasMany
    {
        return $this->hasMany(Isplata::class);
    }

    public function scopeAktivni(Builder $query): Builder
    {
        return $query->where('status_korisnika', 'aktivan');
    }
}
