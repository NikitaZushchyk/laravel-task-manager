<?php

namespace App\Http\Controllers;

use App\Events\UserAddedToProject;
use App\Events\UserKickedFromProject;
use App\Http\Requests\ProjectRequest;
use App\Models\User;
use App\Services\FileService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    function __construct(
        private FileService $fileService
    )
    {
    }

    //
    function index()
    {
        $user = auth()->user();

        $cacheKey = "user.{$user->id}.projects_dashboard";

        $ttl = now()->addHours(2);

        $projectsData = cache()->remember($cacheKey, $ttl, function () use ($user) {
            return [
                'ownedProjects'       => Project::ownedBy($user)->get(),
                'participatingProjects' => Project::participatingIn($user)->get(),
            ];
        });

        return view('projects.index', $projectsData);
    }

    function create()
    {
        return view('projects.create');
    }

    function store(ProjectRequest $request)
    {
        $validated = $request->validated();
        $path = null;
        if ($request->hasFile('image')) {
            $path = $this->fileService->storeImage($request->file('image'));
        }
        Project::create([
            'user_id' => auth()->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image' => $path
        ]);
        return redirect()->route('projects')->with('success', 'Проєкт успішно створенно!');
    }

    /**
     * @throws AuthorizationException
     */
    function show(Project $project)
    {
        $this->authorize('view', $project);

        $cacheKey = "project.{$project->id}.show";
        $ttl = now()->addHours(2);

        $project = cache()->remember($cacheKey, $ttl, function () use ($project) {
            $project->load('tasks', 'users');

            return $project;
        });

        return view('projects.show', compact('project'));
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

        $dataToUpdate = [
            'title' => $validated['title'],
            'description' => $validated['description'],
        ];

        $oldImagePath = null;

        if ($request->hasFile('image')) {

            if ($project->image) {
                $oldImagePath = $project->image;
            }

            $path = $this->fileService->storeImage($request->file('image'));

            $dataToUpdate['image'] = $path;
        }

        $project->update($dataToUpdate);

        $this->fileService->deleteFile($oldImagePath);

        return redirect()->route('project.show', $project)->with('success', 'Проєкт успішно редаговано!');
    }

    /**
     * @throws AuthorizationException
     */
    function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        if ($project->image) {
            $this->fileService->deleteFile($project->image);
        }
        $project->delete();
        return redirect()->route('projects')->with('success', 'Проєкт успішно видалено!');
    }

    function add(Project $project, Request $request)
    {
        $this->authorize('update', $project);
        $validated = $request->validate(['email' => ['required', 'string', 'email', 'max:255',
            Rule::exists('users', 'email')],
        ], [
            'email.exists' => 'Користувача з таким email не існує.'
        ]);
        $user = User::where('email', $validated['email'])->first();

        if ($project->user_id === $user->id) {
            return redirect()->back()->withErrors(['email' => 'Користувач властник проєкту.']);
        }

        if ($project->users()->where('user_id', $user->id)->exists()) {
            return redirect()->back()->withErrors(['email' => 'Користувач вже участник проєкту.']);
        }

        $project->users()->attach($user->id);
        Cache::forget("project.{$project->id}.show");
        Cache::forget("user.{$user->id}.projects_dashboard");
        UserAddedToProject::dispatch($project, $user,auth()->user());
        return redirect()->back()->with('success', 'Користувач успішно доданий!');
    }
    function kick(Project $project, User $user)
    {
        $this->authorize('update', $project);
        if ($project->user_id == $user->id) {
            return redirect()->back()->with('error', 'Ви не можете видалити власника з проекту.');
        }
        $project->users()->detach($user);
        Cache::forget("project.{$project->id}.show");
        Cache::forget("user.{$user->id}.projects_dashboard");
        UserKickedFromProject::dispatch($project, $user,auth()->user());
        return redirect()->back()->with('success', 'Користувача успішно видалено!');
    }
}
