<?php

namespace App\Services;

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
    }
    public function kickUser(Task $task, User $user){
        $task->users()->detach($user->id);
    }
}
