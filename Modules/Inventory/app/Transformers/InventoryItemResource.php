<?php

namespace Modules\Inventory\App\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'sku' => $this->sku,
            'price' => (float) $this->price,
            'description' => $this->description,
            'current_stock' => $this->whenPivotLoaded('stocks', function () {
                return $this->pivot->quantity;
            }),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
