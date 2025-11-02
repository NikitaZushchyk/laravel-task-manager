<?php

namespace App\Events;

use App\Models\Task;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserKickedFromTask
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     */
    public Task $task;
    public User $user;
    public User $actor;
    public function __construct(Task $task, User $user, User $actor)
    {
        $this->task = $task;
        $this->user = $user;
        $this->actor = $actor;
    }
}
