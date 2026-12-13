<?php

namespace App\Observers;

use App\Models\Warehouse;
use Illuminate\Support\Str;

class WarehouseObserver
{
    /**
     * Handle the Warehouse "creating" event.
     */
    public function creating(Warehouse $warehouse): void
    {
        $warehouse->uuid ??= (string) Str::uuid7();

        $warehouse->business_id = request()->header('Business-ID', 1);

        if (! isset($warehouse->created_by_id)) {
            $warehouse->created_by_id = 1;
        }

        if (auth('api')->check()) {
            $warehouse->created_by_id = auth('api')->user()->id;
        }

        if (request()->headers->get('User-ID')) {
            $warehouse->created_by_id = request()->headers->get('User-ID');
        }

        $warehouse->name             = ($warehouse->name === null) ? $warehouse->name : Str::squish($warehouse->name);
        $warehouse->telephone_number = ($warehouse->telephone_number === null) ? $warehouse->telephone_number : Str::squish($warehouse->telephone_number);
        $warehouse->address          = ($warehouse->address === null) ? $warehouse->address : Str::squish($warehouse->address);
        $warehouse->city             = ($warehouse->city === null) ? $warehouse->city : Str::squish($warehouse->city);
        $warehouse->province         = ($warehouse->province === null) ? $warehouse->province : Str::squish($warehouse->province);
        $warehouse->zip_code         = ($warehouse->zip_code === null) ? $warehouse->zip_code : Str::squish($warehouse->zip_code);
    }

    /**
     * Handle the Warehouse "created" event.
     */
    public function created(Warehouse $warehouse): void
    {
        //
    }

    /**
     * Handle the Warehouse "updating" event.
     */
    public function updating(Warehouse $warehouse): void
    {
        if (auth('api')->check()) {
            $warehouse->updated_by_id = auth('api')->user()->id;
        }

        if (request()->headers->get('User-ID')) {
            $warehouse->updated_by_id = request()->headers->get('User-ID');
        }

        $warehouse->name             = ($warehouse->name === null) ? $warehouse->name : Str::squish($warehouse->name);
        $warehouse->telephone_number = ($warehouse->telephone_number === null) ? $warehouse->telephone_number : Str::squish($warehouse->telephone_number);
        $warehouse->address          = ($warehouse->address === null) ? $warehouse->address : Str::squish($warehouse->address);
        $warehouse->city             = ($warehouse->city === null) ? $warehouse->city : Str::squish($warehouse->city);
        $warehouse->province         = ($warehouse->province === null) ? $warehouse->province : Str::squish($warehouse->province);
        $warehouse->zip_code         = ($warehouse->zip_code === null) ? $warehouse->zip_code : Str::squish($warehouse->zip_code);
    }

    /**
     * Handle the Warehouse "updated" event.
     */
    public function updated(Warehouse $warehouse): void
    {
        //
    }

    /**
     * Handle the Warehouse "deleted" event.
     */
    public function deleted(Warehouse $warehouse): void
    {
        //
    }

    /**
     * Handle the Warehouse "restored" event.
     */
    public function restored(Warehouse $warehouse): void
    {
        //
    }

    /**
     * Handle the Warehouse "force deleted" event.
     */
    public function forceDeleted(Warehouse $warehouse): void
    {
        //
    }
}
