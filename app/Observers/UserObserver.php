<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Str;

class UserObserver
{
    /**
     * Handle the User "creating" event.
     */
    public function creating(User $user): void
    {
        $user->uuid ??= (string) Str::uuid7();

        if (auth('api')->check()) {
            $user->created_by_id = auth('api')->user()->id;
        }

        if (request()->headers->get('User-ID')) {
            $user->created_by_id = request()->headers->get('User-ID');
        }

        $user->name = ($user->name === null) ? $user->name : Str::squish($user->name);
        $user->email = ($user->email === null) ? $user->email : Str::squish($user->email);
        $user->password = ($user->password === null) ? $user->password : Str::squish($user->password);
        $user->security_pin = ($user->security_pin === null) ? $user->security_pin : Str::squish($user->security_pin);
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
    }

    /**
     * Handle the User "updating" event.
     */
    public function updating(User $user): void
    {
        if (blank($user->password ?? null)) {
            unset($user->password);
        }

        if (blank($user->security_pin ?? null)) {
            unset($user->security_pin);
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
