<?php

namespace CarlosDev\ModelChangeLogger;

use Illuminate\Support\ServiceProvider;

class ModelChangeLoggerServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/config/model-change-logger.php', 'model-change-logger');
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/config/model-change-logger.php' => config_path('model-change-logger.php'),
        ], 'model-change-logger-config');

        $this->publishes([
            __DIR__.'/database/migrations/' => database_path('migrations'),
        ], 'model-change-logger-migrations');

        $this->loadMigrationsFrom(__DIR__.'/database/migrations');
    }
}
