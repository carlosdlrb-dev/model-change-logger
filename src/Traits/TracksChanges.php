<?php

namespace CarlosDev\ModelChangeLogger\Traits;

use CarlosDev\ModelChangeLogger\Models\ModelChange;
use Illuminate\Support\Facades\Auth;

trait TracksChanges
{
    public static function bootTracksChanges()
    {
        static::created(function ($model) {
            self::logModelChange($model, 'created', null, self::auditableAttributes($model, $model->getAttributes()));
        });

        static::updated(function ($model) {
            $changes = $model->getChanges();

            if ($model->usesTimestamps()) {
                unset($changes[$model->getUpdatedAtColumn()]);
            }

            $changes = self::auditableAttributes($model, $changes);

            if (!empty($changes)) {
                // getOriginal() still holds pre-save values here; it is synced after the updated event.
                $original = array_intersect_key($model->getOriginal(), $changes);
                self::logModelChange($model, 'updated', $original, $changes);
            }
        });

        static::deleted(function ($model) {
            $event = method_exists($model, 'isForceDeleting') && $model->isForceDeleting()
                ? 'force_deleted'
                : 'deleted';

            self::logModelChange($model, $event, self::auditableAttributes($model, $model->getAttributes()), null);
        });
    }

    private static function auditableAttributes($model, array $attributes): array
    {
        $auditFields = property_exists($model, 'auditFields') ? $model->auditFields : null;

        if (is_array($auditFields)) {
            $attributes = array_intersect_key($attributes, array_flip($auditFields));
        }

        return array_diff_key($attributes, array_flip($model->getHidden()));
    }

    private static function logModelChange($model, string $event, ?array $old, ?array $new): void
    {
        ModelChange::create([
            'model_type' => get_class($model),
            'model_id'   => $model->getKey(),
            'old_value'  => $old === null ? null : json_encode($old),
            'new_value'  => $new === null ? null : json_encode($new),
            'user_id'    => Auth::id(),
            'event'      => $event,
            'changed_at' => now(),
        ]);
    }
}
