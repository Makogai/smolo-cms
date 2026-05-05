<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;

class BlamableObserver
{
    public function creating(Model $model): void
    {
        if (! auth()->check()) {
            return;
        }

        $userId = auth()->id();

        if ($this->hasColumn($model, 'created_by') && empty($model->created_by)) {
            $model->created_by = $userId;
        }

        if ($this->hasColumn($model, 'updated_by') && empty($model->updated_by)) {
            $model->updated_by = $userId;
        }
    }

    public function updating(Model $model): void
    {
        if (! auth()->check()) {
            return;
        }

        if ($this->hasColumn($model, 'updated_by')) {
            $model->updated_by = auth()->id();
        }
    }

    private function hasColumn(Model $model, string $column): bool
    {
        return in_array($column, $model->getFillable(), true)
            || array_key_exists($column, $model->getAttributes())
            || \Illuminate\Support\Facades\Schema::hasColumn($model->getTable(), $column);
    }
}
