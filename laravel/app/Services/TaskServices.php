<?php

namespace App\Services;

use App\Events\UserAddedToTask;
use App\Events\UserKickedFromTask;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class TaskServices
{
    public function createTask(Project $project, array $validatedData) : Task
    {
        $validatedData['project_id'] = $project->id;

        return Task::create($validatedData);
    }
    public function editTask(Task $task, array $validatedData) : Task{
        $task->update($validatedData);
        return $task;
    }
    public function deleteTask(Task $task){
        $task->delete();
    }
    public function addUser(Task $task, array $validatedData)
    {
        $userId = $validatedData['user_id'];

        $task->users()->attach($userId);
        $user = $task->users()->find($userId);
        UserAddedToTask::dispatch($task, $user, auth()->user());
    }
    public function kickUser(Task $task, User $user){
        $task->users()->detach($user->id);
        UserKickedFromTask::dispatch($task, $user, auth()->user());
    }
}
