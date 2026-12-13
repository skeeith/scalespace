<?php

namespace App\Observers;

use App\Models\CostCenter;
use Illuminate\Support\Str;

class CostCenterObserver
{
    /**
     * Handle the CostCenter "creating" event.
     */
    public function creating(CostCenter $costCenter): void
    {
        $costCenter->uuid ??= (string) Str::uuid7();
        $costCenter->business_id = request()->header('Business-ID', 1);

        if (! isset($costCenter->created_by_id)) {
            $costCenter->created_by_id = 1;
        }

        if (auth('api')->check()) {
            $costCenter->created_by_id = auth('api')->user()->id;
        }

        if (request()->headers->get('User-ID')) {
            $costCenter->created_by_id = request()->headers->get('User-ID');
        }
    }

    /**
     * Handle the CostCenter "created" event.
     */
    public function created(CostCenter $costCenter): void
    {
        //
    }

    /**
     * Handle the CostCenter "updated" event.
     */
    public function updated(CostCenter $costCenter): void
    {
        //
    }

    /**
     * Handle the CostCenter "deleted" event.
     */
    public function deleted(CostCenter $costCenter): void
    {
        //
    }

    /**
     * Handle the CostCenter "restored" event.
     */
    public function restored(CostCenter $costCenter): void
    {
        //
    }

    /**
     * Handle the CostCenter "force deleted" event.
     */
    public function forceDeleted(CostCenter $costCenter): void
    {
        //
    }
}
