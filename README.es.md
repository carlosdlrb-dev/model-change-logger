# Model Change Logger
![CI](https://github.com/carlosdlrb-dev/model-change-logger/actions/workflows/ci.yml/badge.svg)

**Libreria Laravel para registrar cambios (create, update, delete) en modelos.**  
Registra snapshots JSON de cambios, el usuario responsable y la fecha del cambio en una tabla.

---

## 📦 Instalacion

Agrega el paquete a tu proyecto con Composer:
```bash
composer require carlosdev/model-change-logger
```

Asegurate de tener PHP 8.2+ y Laravel 11 - 13.

## 🔧 Configuracion

Ejecuta las migraciones:
```bash
php artisan migrate
```

(Opcional) Publica la migracion para personalizarla:
```bash
php artisan vendor:publish --tag=model-change-logger-migrations
```

Usa el trait en el modelo que quieres auditar:
```php
use CarlosDev\ModelChangeLogger\Traits\TracksChanges;

class JobOffer extends Model
{
    use TracksChanges;
}
```

(Opcional) Auditar solo atributos especificos:
Si quieres registrar solo ciertos atributos, define la propiedad $auditFields en tu modelo:
```php
protected array $auditFields = ['job_offer_status_id', 'title'];
```

## 🧪 Ejemplos

### Create
```php
$post = Post::create([
        'title' => 'Hello World',
        'content' => 'First post',
]);
```

Valores registrados:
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

Valores registrados:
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

Valores registrados:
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

## 🧠 Que registra?

- JSON con valores old/new para los atributos cambiados en update().
- JSON con todos los atributos auditados en create.
- Deletes (delete y forceDelete), guardando un snapshot JSON en old_value.
- Restauraciones de soft delete (evento `restored`).
- Usuario responsable (id y clase morph, usando el guard por defecto actual).
- Modelo afectado e ID.
- Fecha y hora del cambio.

Los atributos del `$hidden` del modelo nunca se registran.

## 🔎 Leer el historial

```php
$post->modelChanges; // morphMany de ModelChange

$change->old_value;  // array (cast)
$change->model;      // el modelo auditado (morphTo)
$change->user;       // el usuario que hizo el cambio (morphTo)
```

## 🧹 Limpieza (pruning)

Los registros con mas de `prune_after_days` dias (365 por defecto) se pueden borrar con `model:prune` de Laravel. Programalo en `routes/console.php`:
```php
use CarlosDev\ModelChangeLogger\Models\ModelChange;

Schedule::command('model:prune', ['--model' => [ModelChange::class]])->daily();
```

Para cambiar la retencion, publica la configuracion:
```bash
php artisan vendor:publish --tag=model-change-logger-config
```

## ⚠️ Limitaciones

- Los updates/deletes masivos (`Post::where(...)->update()`) no disparan eventos de Eloquent, asi que no se registran.
- `user_id` sale del guard por defecto. Las rutas protegidas con `auth:<guard>` lo fijan como guard por defecto automaticamente.

## 📄 Estructura de la tabla model_changes

| Columna | Descripcion |
|-------|-------------|
| model_type | Clase del modelo afectado (App\Models\X) |
| model_id | ID del modelo modificado |
| old_value | Valor anterior |
| new_value | Valor nuevo |
| user_id | ID del usuario que hizo el cambio |
| user_type | Clase (o alias morph) del usuario que hizo el cambio |
| event | Tipo de evento (updated, deleted, etc.) |
| changed_at | Fecha y hora del cambio |


## ✅ Compatibilidad

- PHP: >= 8.2
- Laravel: ^11.0 - ^13.0

## 📬 Contribuciones

Sugerencias, mejoras y pull requests son bienvenidos! 🚀

Este paquete esta pensado para proyectos que requieren trazabilidad de cambios sin depender de paquetes de auditoria complejos.

## 📄 Licencia

MIT © CarlosDev
