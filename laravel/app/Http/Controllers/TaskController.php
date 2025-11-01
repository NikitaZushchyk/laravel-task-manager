<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddUserTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskServices;
use Illuminate\Auth\Access\AuthorizationException;

class TaskController extends Controller
{
    function __construct(private TaskServices $taskServices)
    {}
    /**
     * @throws AuthorizationException
     */
    function show(Project $project, Task $task){
        $this->authorize('view', $project);

        return view('projects.tasks.show', compact('project', 'task'));
    }

    /**
     * @throws AuthorizationException
     */
    function create(Project $project){
        $this->authorize('update', $project);
        return view('projects.tasks.create', compact('project'));
    }

    function store(Project $project, StoreTaskRequest $request){
        $this->authorize('update', $project);
        $task = $request->validated();
        $task = $this->taskServices->createTask($project, $task);
        return redirect()->route('task.show', [$project, $task])
            ->with('success', 'Завдання успішно створено!');
    }

    function edit(Project $project, Task $task){
        $this->authorize('update', $project);
        return view('projects.tasks.edit', compact('project', 'task'));
    }

    function update(Project $project, Task $task, StoreTaskRequest $request){
        $this->authorize('update', $project);
        $data = $request->validated();
        $this->taskServices->editTask($task, $data);
        return redirect()->route('task.show', [$project, $task])->with('success', 'Завдання успішно оновлено!');
    }

    function destroy(Project $project, Task $task){
        $this->authorize('update', $project);
        $this->taskServices->deleteTask($task);
        return redirect()->route('project.show', $project)->with('success', 'Завдання успішно видалено!');
    }

    function add(Project $project, Task $task, AddUserTaskRequest $request){
        $this->authorize('update', $project);
        $data = $request->validated();
        $this->taskServices->addUser($task,$data);
        return redirect()->route('task.show', [$project, $task])->with('success', 'Користувача успішно додано!');
    }

    function kick(Project $project, Task $task, User $user){
        $this->authorize('update', $project);
        $this->taskServices->kickUser($task,$user);
        return redirect()->route('task.show', [$project, $task])->with('success', 'Користувача успішно видалено!');
    }
}
