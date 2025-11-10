<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddUserProjectRequest;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectServices;
use Illuminate\Auth\Access\AuthorizationException;

class ProjectController extends Controller
{
    function __construct(
        private ProjectServices $projectServices)
    {
    }

    function index()
    {
        $data = $this->projectServices->indexDashboard();
        return view('projects.index', $data);
    }

    function create()
    {
        return view('projects.create');
    }

    function store(ProjectRequest $request)
    {
        $validated = $request->validated();
        $imageFile = $request->hasFile('image') ? $request->file('image') : null;

        $this->projectServices->createProject($validated, $imageFile);
        return redirect()->route('projects')->with('success', 'Проєкт успішно створенно!');
    }

    /**
     * @throws AuthorizationException
     */
    function show(Project $project)
    {
        $this->authorize('view', $project);
        $projectData = $this->projectServices->showProject($project);
        return view('projects.show', ['project' => $projectData]);
    }

    /**
     * @throws AuthorizationException
     */
    function edit(Project $project)
    {
        $this->authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    /**
     * @throws AuthorizationException
     */
    function update(ProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);
        $validated = $request->validated();
        $imageFile = $request->hasFile('image') ? $request->file('image') : null;

        $project = $this->projectServices->updateProject($project, $validated, $imageFile);

        return redirect()->route('project.show', $project)->with('success', 'Проєкт успішно редаговано!');
    }

    /**
     * @throws AuthorizationException
     */
    function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $this->projectServices->deleteProject($project);
        return redirect()->route('projects')->with('success', 'Проєкт успішно видалено!');
    }

    function add(Project $project, AddUserProjectRequest $request)
    {
        $validated = $request->validated();

        $this->projectServices->addUser($project, $validated);

        return redirect()->back()->with('success', 'Користувач успішно доданий!');
    }

    /**
     * @throws AuthorizationException
     */
    function kick(Project $project, User $user)
    {
        $this->authorize('update', $project);
        $this->projectServices->kickUser($project, $user);
        return redirect()->back()->with('success', 'Користувача успішно видалено!');
    }
}
