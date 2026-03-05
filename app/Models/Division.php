<?php

namespace App\Models;

use App\Observers\DivisionObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\Inventory;
use App\Models\Category;
use App\Models\ProductItem;
use App\Models\ProductIn;
use App\Models\ProductOut;

#[ObservedBy(DivisionObserver::class)]
class Division extends Model
{
    protected $table = 'divisions';

    protected $fillable = [
        'name',
        'slug',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'division_user');
    }

    public function inventory(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function source(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function productItem(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }

    public function productIn(): HasMany
    {
        return $this->hasMany(ProductIn::class);
    }

    public function productOut(): HasMany
    {
        return $this->hasMany(ProductOut::class);
    }

    // /** @return HasMany<\App\Models\Inventory, self> */
    // public function inventories(): HasMany
    // {
    //     return $this->hasMany(\App\Models\Inventory::class);
    // }


    // /** @return HasMany<\App\Models\ProductIn, self> */
    // public function productIns(): HasMany
    // {
    //     return $this->hasMany(\App\Models\ProductIn::class);
    // }


    // /** @return HasMany<\App\Models\ProductItem, self> */
    // public function productItems(): HasMany
    // {
    //     return $this->hasMany(\App\Models\ProductItem::class);
    // }


    // /** @return HasMany<\App\Models\ProductOut, self> */
    // public function productOuts(): HasMany
    // {
    //     return $this->hasMany(\App\Models\ProductOut::class);
    // }


    /** @return HasMany<\App\Models\ProcurementRequest, self> */
    public function procurementRequests(): HasMany
    {
        return $this->hasMany(\App\Models\ProcurementRequest::class);
    }

}
