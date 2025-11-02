<?php

namespace App\Listeners;

use App\Events\UserKickedFromProject;
use App\Notifications\KickFromProjectNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendProjectKickedNotification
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
        Notification::send($event->user, new KickFromProjectNotification($event->project, $event->actor));
    }
}
