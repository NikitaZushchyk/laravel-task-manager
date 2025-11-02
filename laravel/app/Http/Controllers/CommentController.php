<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;

class CommentController extends Controller
{
    function store(Project $project,Task $task ,CommentRequest $request){
        $data = $request->validated();
        Comment::create([
            'content' => $data['content'],
            'task_id' => $task->id,
            'user_id' => auth()->id(),
        ]);
        return redirect()->back()->with('message', 'Коментарій додано!');
    }
    function delete(Project $project, Task $task, Comment $comment){
        if($comment->user_id != auth()->id() && $project->user_id != auth()->id()){
            return redirect()->back()->with('message', 'Ви не можете видалити цей коментар!');
        }
        $comment->delete();
        return redirect()->back()->with('message', 'Коментарій видалено!');
    }
}
