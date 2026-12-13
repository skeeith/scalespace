<?php

namespace App\Observers;

use App\Models\Branch;
use Illuminate\Support\Str;

class BranchObserver
{
    /**
     * Handle the Branch "creating" event.
     */
    public function creating(Branch $branch): void
    {
        $branch->uuid ??= (string) Str::uuid7();
        $branch->business_id = request()->header('Business-ID', 1);

        if (! isset($branch->created_by_id)) {
            $branch->created_by_id = 1;
        }

        if (auth('api')->check()) {
            $branch->created_by_id = auth('api')->user()->id;
        }

        if (request()->headers->get('User-ID')) {
            $branch->created_by_id = request()->headers->get('User-ID');
        }

        $branch->name             = ($branch->name === null) ? $branch->name : Str::squish($branch->name);
        $branch->telephone_number = ($branch->telephone_number === null) ? $branch->telephone_number : Str::squish($branch->telephone_number);
        $branch->address          = ($branch->address === null) ? $branch->address : Str::squish($branch->address);
        $branch->city             = ($branch->city === null) ? $branch->city : Str::squish($branch->city);
        $branch->province         = ($branch->province === null) ? $branch->province : Str::squish($branch->province);
        $branch->zip_code         = ($branch->zip_code === null) ? $branch->zip_code : Str::squish($branch->zip_code);
    }

    /**
     * Handle the Branch "created" event.
     */
    public function created(Branch $branch): void
    {
        //
    }

    /**
     * Handle the Branch "updating" event.
     */
    public function updating(Branch $branch): void
    {
        if (auth('api')->check()) {
            $branch->updated_by_id = auth('api')->user()->id;
        }

        if (request()->headers->get('User-ID')) {
            $branch->updated_by_id = request()->headers->get('User-ID');
        }

        $branch->name             = ($branch->name === null) ? $branch->name : Str::squish($branch->name);
        $branch->telephone_number = ($branch->telephone_number === null) ? $branch->telephone_number : Str::squish($branch->telephone_number);
        $branch->address          = ($branch->address === null) ? $branch->address : Str::squish($branch->address);
        $branch->city             = ($branch->city === null) ? $branch->city : Str::squish($branch->city);
        $branch->province         = ($branch->province === null) ? $branch->province : Str::squish($branch->province);
        $branch->zip_code         = ($branch->zip_code === null) ? $branch->zip_code : Str::squish($branch->zip_code);
    }

    /**
     * Handle the Branch "updated" event.
     */
    public function updated(Branch $branch): void
    {
        //
    }

    /**
     * Handle the Branch "deleted" event.
     */
    public function deleted(Branch $branch): void
    {
        //
    }

    /**
     * Handle the Branch "restored" event.
     */
    public function restored(Branch $branch): void
    {
        //
    }

    /**
     * Handle the Branch "force deleted" event.
     */
    public function forceDeleted(Branch $branch): void
    {
        //
    }
}
