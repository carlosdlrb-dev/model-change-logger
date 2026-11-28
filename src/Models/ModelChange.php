<?php
namespace CarlosDev\ModelChangeLogger\Models;

use Illuminate\Database\Eloquent\Model;

class ModelChange extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'model_type',
        'model_id',
        'old_value',
        'new_value',
        'user_id',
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
}
