<?php

namespace App\Concerns;

use App\Models\AuditLog;

trait LogsAudit
{
    public static function bootLogsAudit(): void
    {
        static::created(fn ($model) => self::writeAudit($model, 'created'));
        static::updated(fn ($model) => self::writeAudit($model, 'updated'));
        static::deleted(fn ($model) => self::writeAudit($model, 'deleted'));

        if (method_exists(static::class, 'restored')) {
            static::restored(fn ($model) => self::writeAudit($model, 'restored'));
        }
    }

    protected static function writeAudit($model, string $action): void
    {
        try {
            $changes = match ($action) {
                'updated' => [
                    'old' => array_intersect_key($model->getOriginal(), $model->getDirty()),
                    'new' => $model->getChanges(),
                ],
                'deleted' => ['old' => $model->getOriginal(), 'new' => null],
                default   => ['old' => null, 'new' => $model->getAttributes()],
            };

            AuditLog::create([
                'user_id'        => optional(auth()->user())->id,
                'action'         => $action,
                'auditable_type' => $model::class,
                'auditable_id'   => $model->getKey(),
                'old_values'     => $changes['old'] ?: null,
                'new_values'     => $changes['new'] ?: null,
                'ip'             => request()->ip(),
                'user_agent'     => substr((string) request()->userAgent(), 0, 255),
            ]);
        } catch (\Throwable $e) {
            // Audit log must never break app flow.
            logger()->warning('Audit log write failed', ['error' => $e->getMessage()]);
        }
    }
}
