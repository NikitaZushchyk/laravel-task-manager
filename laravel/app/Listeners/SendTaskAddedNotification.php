<?php

namespace App\Listeners;

use App\Events\UserAddedToTask;
use App\Notifications\AddToTaskNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendTaskAddedNotification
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
    public function handle(UserAddedToTask $event): void
    {
        Notification::send($event->user, new AddToTaskNotification($event->task, $event->actor));
    }
}
