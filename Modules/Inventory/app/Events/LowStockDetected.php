<?php

namespace Modules\Inventory\App\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Inventory\App\Models\Stock;

class LowStockDetected
{
    use SerializesModels;

    public function __construct(public Stock $stock)
    {
    }
}
