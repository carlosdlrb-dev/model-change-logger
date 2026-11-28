# Model Change Logger
![CI](https://github.com/carlosdlrb-dev/model-change-logger/actions/workflows/ci.yml/badge.svg)

[Leer en Espanol](README.es.md)

**Laravel library for recording changes (create, update, delete) in models.**  
Records JSON snapshots of changes, the responsible user, and the date of the change in a database table.

---

## 📦 Installation

Add the package to your project via Composer:
```bash
composer require carlosdev/model-change-logger
```

Make sure you have PHP 8.2+ and Laravel 11 - 13.

## 🔧 Configuration

Run the migrations:
```bash
php artisan migrate
```

(Optional) Publish the migration to customize it:
```bash
php artisan vendor:publish --tag=model-change-logger-migrations
```

Use the trait in the model you want to audit:
```php
use CarlosDev\ModelChangeLogger\Traits\TracksChanges;

class JobOffer extends Model
{
    use TracksChanges;
}
```

(Optional) Audit only specific attributes:
If you want to record only certain attributes, define the $auditFields property in your model:
```php
protected array $auditFields = ['job_offer_status_id', 'title'];
```

## 🧪 Examples

### Create
```php
$post = Post::create([
        'title' => 'Hello World',
        'content' => 'First post',
]);
```

Recorded values:
```json
{
    "event": "created",
    "old_value": null,
    "new_value": {
        "title": "Hello World",
        "content": "First post"
    }
}
```

### Update
```php
$post->update(['title' => 'New title']);
```

Recorded values:
```json
{
    "event": "updated",
    "old_value": {
        "title": "Hello World"
    },
    "new_value": {
        "title": "New title"
    }
}
```

### Delete
```php
$post->delete();
```

Recorded values:
```json
{
    "event": "deleted",
    "old_value": {
        "title": "New title",
        "content": "First post"
    },
    "new_value": null
}
```

## 🧠 What does it record?

- JSON payload with old/new values for changed attributes on update().
- JSON payload with all tracked attributes on create.
- Deletions (delete and forceDelete), saving a JSON snapshot of tracked attributes in old_value.
- Soft delete restores (`restored` event).
- Responsible user (id and morph class, using the current default guard).
- Affected model and ID.
- Date and time of the change.

Attributes listed in the model's `$hidden` are never recorded.

## 🔎 Reading the history

```php
$post->modelChanges; // morphMany of ModelChange

$change->old_value;  // array (cast)
$change->model;      // the audited model (morphTo)
$change->user;       // the user who made the change (morphTo)
```

## 🧹 Pruning

Records older than `prune_after_days` (365 by default) can be deleted with Laravel's `model:prune`. Schedule it in `routes/console.php`:
```php
use CarlosDev\ModelChangeLogger\Models\ModelChange;

Schedule::command('model:prune', ['--model' => [ModelChange::class]])->daily();
```

To change the retention, publish the config:
```bash
php artisan vendor:publish --tag=model-change-logger-config
```

## ⚠️ Limitations

- Mass updates/deletes (`Post::where(...)->update()`) don't fire Eloquent events, so they are not recorded.
- `user_id` comes from the default guard. Routes protected by `auth:<guard>` set that guard as default automatically.

## 📄 Structure of the model_changes table

| Column | Description |
|-------|-------------|
| model_type | Class of the affected model (App\Models\X) |
| model_id | ID of the modified model |
| old_value | Previous value |
| new_value | New value |
| user_id | ID of the user who made the change |
| user_type | Class (or morph alias) of the user who made the change |
| event | Type of event (updated, deleted, etc.) |
| changed_at | Date and time of the change |


## ✅ Compatibility

- PHP: >= 8.2
- Laravel: ^11.0 - ^13.0

## 📬 Contributions

Suggestions, improvements, and pull requests are welcome! 🚀

This package is designed for projects that require change traceability without depending on complex auditing packages.

## 📄 License

MIT © CarlosDev