<?php

namespace App\Observers;

use App\Models\Division;

class DivisionObserver
{
    /**
     * Handle the Division "creating" event.
     */
    public function creating(Division $division): void
    {
        $division->slug = str()->slug($division->name);
    }

    /**
     * Handle the Division "created" event.
     */
    public function created(Division $division): void
    {
        //
    }

    /**
     * Handle the Division "updated" event.
     */
    public function updated(Division $division): void
    {
        //
    }

    /**
     * Handle the Division "deleted" event.
     */
    public function deleted(Division $division): void
    {
        //
    }

    /**
     * Handle the Division "restored" event.
     */
    public function restored(Division $division): void
    {
        //
    }

    /**
     * Handle the Division "force deleted" event.
     */
    public function forceDeleted(Division $division): void
    {
        //
    }
}
