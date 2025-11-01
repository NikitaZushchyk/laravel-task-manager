<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        Cache::forget('user:all');
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        Cache::forget('user:all');
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleting(User $user): void
    {
        Cache::forget('user:all');
        $projects = $user->projects;

        foreach ($projects as $project) {
            Cache::forget("project.{$project->id}.show");
        }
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
