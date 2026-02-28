<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ProductItem;
use App\Models\Division;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;

class Inventory extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope('division', function (Builder $query) {
            if (auth()->hasUser() && !auth()->user()->hasRole('super_admin')) {
                $tenant = Filament::getTenant();
                if ($tenant) {
                    $query->where('division_id', $tenant->id);
                }
            }
        });
    }

    protected $table = 'inventories';

    protected $fillable = [
        'inventory_code',
        'name',
        'category_id',
        'unit_id',
        'stock',
        'description',
        'division_id',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function productItems(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
}
