<?php

namespace App\Notifications;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification
{
    use Queueable;
    protected Comment $comment;
    protected User $author;
    /**
     * Create a new notification instance.
     */
    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
        $this->author = $comment->user;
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
    public function toDatabase(object $notifiable): array{
        $task = $this->comment->task;
        $project = $task->project;
        $message = "Користувач '{$this->author->name}' залишив коментар у задачі '{$task->title}' (проєкт '{$project->title}')!";
        $url = route('task.show', [$project, $task]);
        return [
            'message' => $message,
            'url' => $url,
            'author_id' => $this->author->id,
            'project_title' => $project->title,
            'task_title' => $task->title,
        ];
    }
}
