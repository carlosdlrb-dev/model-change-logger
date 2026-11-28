<?php

namespace CarlosDev\ModelChangeLogger\Tests\Models;

use CarlosDev\ModelChangeLogger\Traits\TracksChanges;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use TracksChanges;

    protected $table = 'posts';

    protected $fillable = [
        'title',
        'content',
        'secret',
    ];

    protected $hidden = ['secret'];
}
