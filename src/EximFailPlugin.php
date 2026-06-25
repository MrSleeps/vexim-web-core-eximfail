<?php

namespace VEximweb\Core\EximFail;

use Filament\Contracts\Plugin;
use Filament\Panel;
use VEximweb\Core\EximFail\Filament\Resources\EximFailResource;

class EximFailPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());
        return $plugin;
    }       
    
    public function getId(): string
    {
        return 'eximfail';
    }

    public function register(Panel $panel): void
    {
        // Register the Group resource
        $panel->resources([
            EximFailResource::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        // Any boot logic
    }
}
