<?php

namespace CarlosDev\ModelChangeLogger\Traits;

use CarlosDev\ModelChangeLogger\Models\ModelChange;
use Illuminate\Database\Eloquent\Model;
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

            // SoftDeletes::restore() saves the model, so it reaches this event as an update of deleted_at to null.
            $restored = method_exists($model, 'getDeletedAtColumn')
                && array_key_exists($model->getDeletedAtColumn(), $changes)
                && $changes[$model->getDeletedAtColumn()] === null;

            $changes = self::auditableAttributes($model, $changes);

            if ($restored || !empty($changes)) {
                // getOriginal() still holds pre-save values here; it is synced after the updated event.
                $original = array_intersect_key($model->getOriginal(), $changes);
                self::logModelChange($model, $restored ? 'restored' : 'updated', $original, $changes);
            }
        });

        static::deleted(function ($model) {
            $event = method_exists($model, 'isForceDeleting') && $model->isForceDeleting()
                ? 'force_deleted'
                : 'deleted';

            self::logModelChange($model, $event, self::auditableAttributes($model, $model->getAttributes()), null);
        });
    }

    public function modelChanges()
    {
        return $this->morphMany(ModelChange::class, 'model');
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
        $user = Auth::user();

        ModelChange::create([
            'model_type' => $model->getMorphClass(),
            'model_id'   => $model->getKey(),
            'old_value'  => $old,
            'new_value'  => $new,
            'user_id'    => $user?->getAuthIdentifier(),
            'user_type'  => $user instanceof Model ? $user->getMorphClass() : null,
            'event'      => $event,
            'changed_at' => now(),
        ]);
    }
}
