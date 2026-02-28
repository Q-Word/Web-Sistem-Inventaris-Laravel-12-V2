<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\ProductItem;
use App\Models\Source;
use App\Models\Division;
use Illuminate\Database\Eloquent\Builder;
use Filament\Facades\Filament;

class ProductIn extends Model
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

    protected $table = 'product_ins';

    protected $fillable = [
        'user_id',
        'product_item_id',
        'source_id',
        'in_date',
        'description',
        'division_id'
    ];

    protected $casts = [
        'in_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function productItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
}
