<?php

namespace App\Observers;

use App\Models\Project;
use Illuminate\Support\Facades\Cache;

class ProjectObserver
{
    public function saved(Project $project): void
    {
        Cache::forget("project.{$project->id}.show");
    }

    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
        Cache::forget("user.{$project->user_id}.projects_dashboard");
    }

    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        foreach ($project->users()->get() as $participant) {
            Cache::forget("user.{$participant->id}.projects_dashboard");
        }
        Cache::forget("user.{$project->user_id}.projects_dashboard");
    }

    /**
     * Handle the Project "deleting" event.
     */
    public function deleting(Project $project): void
    {
        Cache::forget("project.{$project->id}.show");

        Cache::forget("user.{$project->user_id}.projects_dashboard");

        foreach ($project->users()->get() as $participant) {
            Cache::forget("user.{$participant->id}.projects_dashboard");
        }
        Cache::forget("user.{$project->user_id}.projects_dashboard");
    }

    /**
     * Handle the Project "restored" event.
     */
    public function restored(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "force deleted" event.
     */
    public function forceDeleted(Project $project): void
    {
        //
    }
}
