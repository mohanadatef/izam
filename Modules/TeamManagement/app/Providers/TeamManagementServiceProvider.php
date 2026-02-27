<?php

namespace Modules\TeamManagement\App\Providers;

use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;

class TeamManagementServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'TeamManagement';

    public function boot(): void
    {
        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
    }

    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }
}
