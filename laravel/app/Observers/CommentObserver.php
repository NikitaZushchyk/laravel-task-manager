<?php

namespace App\Observers;

use App\Models\Comment;
use App\Notifications\NewCommentNotification;
use Illuminate\Support\Facades\Notification;

class CommentObserver
{
    public function created(Comment $comment): void
    {
        $comment->load('user', 'task.users', 'task.project.owner');

        $owner = $comment->task->project->owner;
        $users = $comment->task->users;

        $recipients = $users->push($owner)
            ->unique('id')
            ->except($comment->user->id);

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new NewCommentNotification($comment));
        }
    }
}
