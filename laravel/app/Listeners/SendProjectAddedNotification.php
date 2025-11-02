<?php

namespace App\Listeners;

use App\Events\UserAddedToProject;
use App\Notifications\AddToProjectNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendProjectAddedNotification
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
    public function handle(UserAddedToProject $event): void
    {
        Notification::send($event->user, new AddToProjectNotification($event->project, $event->actor));
    }
}
