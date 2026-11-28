<?php

namespace CarlosDev\ModelChangeLogger\Tests\Models;

use CarlosDev\ModelChangeLogger\Traits\TracksChanges;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class UuidPost extends Model
{
    use HasUuids, TracksChanges;

    protected $fillable = ['title'];
}
