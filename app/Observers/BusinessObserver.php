<?php

namespace App\Observers;

use App\Models\Business;
use Illuminate\Support\Str;

class BusinessObserver
{
    /**
     * Handle the Business "creating" event.
     */
    public function creating(Business $business): void
    {
        $business->uuid ??= (string) Str::uuid7();
    }

    /**
     * Handle the Business "created" event.
     */
    public function created(Business $business): void
    {
        //
    }

    /**
     * Handle the Business "updated" event.
     */
    public function updated(Business $business): void
    {
        //
    }

    /**
     * Handle the Business "deleted" event.
     */
    public function deleted(Business $business): void
    {
        //
    }

    /**
     * Handle the Business "restored" event.
     */
    public function restored(Business $business): void
    {
        //
    }

    /**
     * Handle the Business "force deleted" event.
     */
    public function forceDeleted(Business $business): void
    {
        //
    }
}
