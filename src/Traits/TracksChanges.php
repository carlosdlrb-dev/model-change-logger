<?php

namespace CarlosDev\ModelChangeLogger\Traits;

use CarlosDev\ModelChangeLogger\Models\ModelChange;
use Illuminate\Support\Facades\Auth;

trait TracksChanges
{
    public static function bootTracksChanges()
    {
        static::created(function ($model) {
            $attributes = $model->getAttributes();
            $auditFields = property_exists($model, 'auditFields') ? $model->auditFields : null;

            if (is_array($auditFields)) {
                $attributes = array_intersect_key($attributes, array_flip($auditFields));
            }

            ModelChange::create([
                'model_type' => get_class($model),
                'model_id'   => $model->getKey(),
                'old_value'  => null,
                'new_value'  => json_encode($attributes),
                'user_id'    => Auth::id(),
                'event'      => 'created',
                'changed_at' => now(),
            ]);
        });

        static::updating(function ($model) {
            $original = $model->getOriginal();
            $changes = $model->getDirty();
            $attributes = $model->getAttributes();

            if (empty($changes)) {
                return;
            }

            $auditFields = property_exists($model, 'auditFields') ? $model->auditFields : null;

            $changedOriginal = array_intersect_key($original, $changes);
            $changedAttributes = array_intersect_key($attributes, $changes);

            if (is_array($auditFields)) {
                $allowedFields = array_flip($auditFields);
                $changedOriginal = array_intersect_key($changedOriginal, $allowedFields);
                $changedAttributes = array_intersect_key($changedAttributes, $allowedFields);
            }

            if (!empty($changedAttributes)) {
                ModelChange::create([
                    'model_type' => get_class($model),
                    'model_id'   => $model->getKey(),
                    'old_value'  => json_encode($changedOriginal),
                    'new_value'  => json_encode($changedAttributes),
                    'user_id'    => Auth::id(),
                    'event'      => 'updated',
                    'changed_at' => now(),
                ]);
            }

        });

        static::deleted(function ($model) {
            $event = method_exists($model, 'isForceDeleting') && $model->isForceDeleting()
                ? 'force_deleted'
                : 'deleted';

            $attributes = $model->getAttributes();
            $auditFields = property_exists($model, 'auditFields') ? $model->auditFields : null;

            if (is_array($auditFields)) {
                $attributes = array_intersect_key($attributes, array_flip($auditFields));
            }

            ModelChange::create([
                'model_type' => get_class($model),
                'model_id'   => $model->getKey(),
                'old_value'  => null,
                'new_value'  => json_encode($attributes),
                'user_id'    => Auth::id(),
                'event'      => $event,
                'changed_at' => now(),
            ]);
        });
    }
}
