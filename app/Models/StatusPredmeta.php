<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusPredmeta extends Model
{
    public const KOD_OTVOREN = 'otvoren';
    public const KOD_DOPUNA  = 'dopuna';
    public const KOD_ODOBREN = 'odobren';
    public const KOD_ODBIJEN = 'odbijen';
    public const KOD_PASIVAN = 'pasivan';

    protected $table = 'status_predmeta';

    protected $fillable = ['kod', 'naziv', 'boja', 'redoslijed'];

    public function predmeti(): HasMany
    {
        return $this->hasMany(Predmet::class);
    }

    public static function idByKod(string $kod): ?int
    {
        return static::query()->where('kod', $kod)->value('id');
    }
}
