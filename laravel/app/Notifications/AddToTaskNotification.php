<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AddToTaskNotification extends Notification
{
    use Queueable;
    protected Project $project;
    protected User $actor;
    protected Task $task;

    /**
     * Create a new notification instance.
     */
    public function __construct(Task $task, User $actor)
    {
        $this->task = $task;
        $this->project = $task->project;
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
        $message = "Користувач '{$this->actor->name}' додав вас до завдання '{$this->task->title}' (проєкту '{$this->project->title}')!";
        $url = route('task.show', [$this->project, $this->task]);
        return [
            'message' => $message,
            'url' => $url,
            'actor_id' => $this->actor->id,
            'project_title' => $this->project->title,
            'task_title' => $this->task->title,
        ];
    }
}
