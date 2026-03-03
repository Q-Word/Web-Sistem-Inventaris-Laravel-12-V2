<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Division;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use App\Models\Inventory;
use App\Models\Source;

class ProcurementRequest extends Model
{
    protected $table = 'procurement_requests';

    protected $fillable = [
        'division_id',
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
        'request_by',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',

    ];

    protected $casts = [
        'production_date' => 'date',
        'price' => 'decimal:2',
        'registration_number' => 'integer',
        'approved_at' => 'datetime',
    ];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'request_by');
    }
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }
}
