<?php

declare(strict_types=1);

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Division;

class Role extends SpatieRole
{
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    // /** @return BelongsTo<\App\Models\Division, self> */
    // public function users(): BelongsTo
    // {
    //     return $this->belongsTo(Division::class);
    // }

}
