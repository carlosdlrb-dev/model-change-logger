<?php

namespace CarlosDev\ModelChangeLogger;

use Illuminate\Support\ServiceProvider;

class ModelChangeLoggerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->publishes([
            __DIR__.'/database/migrations/' => database_path('migrations'),
        ], 'model-change-logger-migrations');

        $this->loadMigrationsFrom(__DIR__.'/database/migrations');
    }
}
