<?php

namespace CarlosDev\ModelChangeLogger\Tests\Models;

use CarlosDev\ModelChangeLogger\Traits\TracksChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SoftPost extends Model
{
    use SoftDeletes, TracksChanges;

    protected $fillable = ['title'];
}
