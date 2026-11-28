<?php
namespace CarlosDev\ModelChangeLogger\Models;

use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

class ModelChange extends Model
{
    use MassPrunable;

    public $timestamps = false;

    protected $fillable = [
        'model_type',
        'model_id',
        'old_value',
        'new_value',
        'user_id',
        'user_type',
        'event',
        'changed_at'
    ];

    protected $casts = [
        'old_value' => 'array',
        'new_value' => 'array',
        'changed_at' => 'datetime',
    ];

    public function model()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->morphTo();
    }

    public function prunable()
    {
        return static::where('changed_at', '<', now()->subDays(config('model-change-logger.prune_after_days')));
    }
}
