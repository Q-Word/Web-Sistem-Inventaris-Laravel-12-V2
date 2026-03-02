<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Inventory;
use App\Models\Source;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ProductIn;
use App\Models\ProductOut;
use App\Models\Division;
use Illuminate\Database\Eloquent\Builder;
use Filament\Facades\Filament;

class ProductItem extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::addGlobalScope('division', function (Builder $query) {
        $user = auth()->user();

        if ($user && $user->isSuperAdmin()) {
            return; // jangan scope apa-apa
        }

        $tenant = Filament::getTenant();

        if ($tenant) {
            $query->where('division_id', $tenant->id);
        }
    });
    }

    protected $table = 'product_items';

    protected $fillable = [
        'inventory_id',
        'name',
        'registration_number',
        'brand',
        'type',
        'size',
        'material',
        'production_date',
        'nomor_pabrik',
        'nomor_rangka',
        'nomor_mesin',
        'nomor_polisi',
        'nomor_bpkb',
        'source_id',
        'price',
        'description',
        'status',
        'division_id',
    ];

    protected $casts = [
        'production_date' => 'date',
        'price' => 'decimal:2',
        'registration_number' => 'integer',
    ];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function productIn(): HasMany
    {
        return $this->hasMany(ProductIn::class);
    }

    public function productOut(): HasMany
    {
        return $this->hasMany(ProductOut::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
}
