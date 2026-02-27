<?php

namespace Modules\Inventory\App\Data;

use Spatie\LaravelData\Data;
use Illuminate\Validation\Rule;

class WarehouseData extends Data
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $location,
    ) {}

    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
        ];
    }
}
