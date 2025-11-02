<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AddToProjectNotification extends Notification
{
    use Queueable;
    protected Project $project;
    protected User $actor;

    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project, User $actor)
    {
        $this->project = $project;
        $this->actor = $actor;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }
    public function toDatabase(object $notifiable): array
    {
        $message = "Користувач '{$this->actor->name}' додав вас до проєкту '{$this->project->title}'!";
        $url = route('project.show', $this->project);
        return [
            'message' => $message,
            'url' => $url,
            'actor_id' => $this->actor->id,
            'project_title' => $this->project->title,
        ];
    }
}
