<?php

namespace App\Events;

use App\Models\Project;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserKickedFromProject
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     */
    public Project $project;
    public User $user;
    public User $actor;
    public function __construct(Project $project, User $user, User $actor)
    {
        $this->project = $project;
        $this->user = $user;
        $this->actor = $actor;
    }
}
