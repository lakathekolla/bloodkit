<?php
declare(strict_types=1);

namespace LakruoneX\Blood\Laravel;

use Illuminate\Support\ServiceProvider;
use LakruoneX\Blood\Engine;

final class BloodServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/blood.php', 'blood');
        $this->app->singleton(Engine::class, function ($app): Engine {
            return new Engine(
                $app['config']->get('blood.driver', 'auto'),
                $app['config']->get('blood.library'),
                $app['config']->get('blood.worker')
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([__DIR__ . '/../../config/blood.php' => config_path('blood.php')], 'blood-config');
    }
}
