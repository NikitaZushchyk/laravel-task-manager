<?php

namespace App\Listeners;

use App\Events\UserKickedFromTask;
use App\Notifications\KickFromTaskNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendTaskKickedNotification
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
    public function handle(UserKickedFromTask $event): void
    {
        Notification::send($event->user, new KickFromTaskNotification($event->task, $event->actor));
    }
}
