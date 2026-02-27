<?php

namespace Modules\Inventory\App\Listeners;

use Modules\Inventory\App\Events\LowStockDetected;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class NotifyAdminOfLowStock implements ShouldQueue
{
    public function handle(LowStockDetected $event): void
    {
        // For the sake of this test, we just log it.
        // In a real app, you'd use Mail::to($admin)->send(...)
        Log::warning("Low stock detected for item: {$event->stock->inventoryItem->name} in warehouse: {$event->stock->warehouse->name}. Current quantity: {$event->stock->quantity}");
    }
}
