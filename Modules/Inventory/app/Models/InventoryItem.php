<?php

namespace Modules\Inventory\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
// use Modules\Inventory\Database\Factories\InventoryItemFactory;

use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'sku',
        'price',
        'description',
    ];

    // protected static function newFactory(): InventoryItemFactory
    // {
    //     // return InventoryItemFactory::new();
    // }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function warehouses(): BelongsToMany
    {
        return $this->belongsToMany(Warehouse::class, 'stocks')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Scope for searching by name.
     */
    public function scopeSearchByName(Builder $query, ?string $name): Builder
    {
        return $query->when($name, fn ($q) => $q->where('name', 'like', "%{$name}%"));
    }

    /**
     * Scope for filtering by price range.
     */
    public function scopePriceRange(Builder $query, ?float $min, ?float $max): Builder
    {
        return $query->when($min, fn ($q) => $q->where('price', '>=', $min))
                     ->when($max, fn ($q) => $q->where('price', '<=', $max));
    }
}
