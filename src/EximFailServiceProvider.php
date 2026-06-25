<?php
namespace VEximweb\Core\EximFail;

use Filament\Panel;
use Illuminate\Support\ServiceProvider;

class EximFailServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/eximfail.php',
            'eximfail'
        );
        Panel::configureUsing(function (Panel $panel) {
            $panel->plugin(EximFailPlugin::make());
        });  
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        //$this->loadViewsFrom(__DIR__ . '/../resources/views', 'eximfail');
        //$this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->publishes([
            __DIR__ . '/../config/eximfail.php' => config_path('eximfail.php'),
        ], 'eximfail-config');
        if ($this->app->runningInConsole()) {
            $this->commands([

            ]);
        }
    }
}
