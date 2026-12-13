<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        static::created(function (Model $model): void {
            static::writeAudit($model, 'created', ['attributes' => $model->getAttributes()]);
        });

        static::updated(function (Model $model): void {
            $changes = [];
            $previous=$model->getPrevious();
            foreach ($model->getChanges() as $key => $newValue) {
                if (in_array($key, [$model->getUpdatedAtColumn()], true)) {
                    continue;
                }
                $changes[$key] = [
                    'old' => $previous[$key] ?? null,
                    'new' => $newValue,
                ];
            }
            if ($changes) {
                static::writeAudit($model, 'updated', $changes);
            }
        });

        static::deleted(function (Model $model): void {
            static::writeAudit($model, 'deleted', ['attributes' => $model->getAttributes()]);
        });
    }

    protected static function writeAudit(Model $model, string $action, array $changes): void
    {
        if (! class_exists(AuditLog::class) || ! $model->getConnection()->getSchemaBuilder()->hasTable('audit_logs')) {
            return;
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $model::class,
            'model_id' => $model->getKey(),
            'changes' => $changes,
            'ip_address' => request()->ip(),
        ]);
    }
}
