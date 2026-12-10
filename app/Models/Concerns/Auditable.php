<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        static::created(function ($model) {
            AuditLog::log(
                'create',
                'Menambah ' . static::auditLabel($model),
                $model,
                null,
                $model->getAttributes()
            );
        });

        static::updated(function ($model) {
            $changes = $model->getChanges();
            unset($changes['updated_at']);

            if (empty($changes)) {
                return;
            }

            AuditLog::log(
                'update',
                'Mengubah ' . static::auditLabel($model),
                $model,
                array_intersect_key($model->getOriginal(), $changes),
                $changes
            );
        });

        static::deleted(function ($model) {
            AuditLog::log(
                'delete',
                'Menghapus ' . static::auditLabel($model),
                $model,
                $model->getOriginal(),
                null
            );
        });
    }

    protected static function auditLabel($model): string
    {
        $name = $model->name ?? $model->code ?? null;

        return class_basename($model) . ' ' . ($name ?: '#' . $model->getKey());
    }
}