<?php

namespace CarlosDev\ModelChangeLogger\Tests\Models;

class AuditedPost extends Post
{
    protected array $auditFields = ['title'];
}
