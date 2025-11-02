<?php

namespace App\Listeners;

use App\Events\UserKickedFromProject;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class DetachUserFromProjectTasks
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserKickedFromProject $event): void
    {
        $project = $event->project;
        $user = $event->user;

        $taskIds = $project->tasks()->pluck('id');

        if ($taskIds->isNotEmpty()) {
            DB::table('task_user')
                ->where('user_id', $user->id)
                ->whereIn('task_id', $taskIds)
                ->delete();
        }
    }
}
