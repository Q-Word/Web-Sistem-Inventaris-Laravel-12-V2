<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Models\Contracts\HasTenants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use App\Models\ProductIn;
use Filament\Panel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use App\Models\ProcurementRequest;
use App\Models\Division;

class User extends Authenticatable implements HasTenants
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function productIn()
    {
        return $this->hasMany(ProductIn::class);
    }

    public function productOut()
    {
        return $this->hasMany(productOut::class);
    }

    public function procurementRequest(): HasMany
    {
        return $this->hasMany(ProcurementRequest::class);
    }
    //GLOBAL SUPER ADMIN

    /**
     * Relasi custom untuk mengambil role tanpa scope tenant (Global).
     * Ini diperlukan karena $this->roles() milik Spatie otomatis memfilter berdasarkan tenant aktif.
     */
    public function rolesGlobal(): MorphToMany
    {
        return $this->morphToMany(
            config('permission.models.role'),
            'model',
            config('permission.table_names.model_has_roles'),
            config('permission.column_names.model_morph_key'),
            config('permission.column_names.role_pivot_key')
        );
    }

    public function isSuperAdmin(): bool
    {
        // Cek apakah user punya role super_admin dengan division_id NULL (Global)
        // Menggunakan $this->rolesGlobal (property) agar hasil query dicache oleh Laravel (Eager Loading)
        return $this->rolesGlobal->contains(function ($role) {
            return $role->name === 'super_admin' && is_null($role->division_id);
        });
        // return $this->rolesGlobal()
        //     ->where('name', 'super_admin')
        //     ->whereNull('roles.division_id')
        //     ->exists();
    }

    //MULTI TENANT

    public function division(): BelongsToMany
    {
        return $this->belongsToMany(Division::class, 'division_user');
    }

    public function getTenants(Panel $panel): Collection
    {
        if ($this->isSuperAdmin()) {
            return Division::all();
        }

        return $this->division;
    }

    public function canAccessTenant(Model $tenant): bool
    {
        // Jika Global Super Admin, izinkan akses ke semua tenant
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->division()->whereKey($tenant)->exists();
    }
}
