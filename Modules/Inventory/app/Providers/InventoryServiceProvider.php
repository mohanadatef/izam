<?php

namespace Modules\Inventory\App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Nwidart\Modules\Traits\PathNamespace;

class InventoryServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Inventory';

    public function boot(): void
    {
        Gate::policy(\Modules\Inventory\App\Models\InventoryItem::class, \Modules\Inventory\App\Policies\InventoryItemPolicy::class);
        Gate::policy(\Modules\Inventory\App\Models\Warehouse::class, \Modules\Inventory\App\Policies\WarehousePolicy::class);

        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
    }

    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }
}
