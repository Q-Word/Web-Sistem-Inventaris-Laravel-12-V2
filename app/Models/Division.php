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
}
