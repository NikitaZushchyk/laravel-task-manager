<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    //
    function index()
    {
        $user = auth()->user();
        $ownedProjects = $user->ownedProjects;
        $participatingProjects = $user->projects;

        return view('projects.index', compact('ownedProjects', 'participatingProjects'));
    }
    function create(){
        return view('projects.create');
    }
    function store(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
        }
        Project::create([
            'user_id' => auth()->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image' => $path
        ]);
        return redirect()->route('projects')->with('success', 'Проєкт успішно створенно!');
    }
    function show(Project $project){
        $user = auth()->user();
        $isOwner = ($user->id === $project->user_id);
        $isMember = $project->users()->where('user_id', $user->id)->exists();
        $isAdmin = ($user->role === 'admin');
        if (!$isOwner && !$isMember && !$isAdmin) {
            abort(403, 'Ви не маєте доступу до перегляду цього проєкту');
        }

        return view('projects.show', compact('project'));
    }
    function edit(Project $project){
        if (auth()->id() !== $project->user_id) {
            abort(403, 'Ви не маєте доступу до цієї сторінки');
        }
        return view('projects.edit', compact('project'));
    }
    function update(Request $request, Project $project){
        if (auth()->id() !== $project->user_id) {
            abort(403, 'Ви не маєте доступу до цієї сторінки');
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);
        $dataToUpdate = [
            'title' => $validated['title'],
            'description' => $validated['description'],
        ];
        $oldImagePath = null;

        if ($request->hasFile('image')) {

            if ($project->image) {
                $oldImagePath = $project->image;
            }

            $path = $request->file('image')->store('project_covers', 'public');

            $dataToUpdate['image'] = $path;
        }

        $project->update($dataToUpdate);

        if($oldImagePath){
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('project.show',$project)->with('success', 'Проєкт успішно редаговано!');
    }
    function destroy(Project $project){
        if (auth()->id() !== $project->user_id) {
            abort(403, 'Ви не маєте доступу до цієї сторінки');
        }
        $project->delete();
        return redirect()->route('projects')->with('success', 'Проєкт успішно видалено!');
    }
    function add(Project $project, Request $request){
        $validated = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::exists('users', 'email')
            ],
        ], [
            'email.exists' => 'Користувача з таким email не існує.'
        ]);
        $user = User::where('email', $validated['email'])->first();

        if($project->user_id === $user->id){
            return redirect()->back()->withErrors(['email' => 'Користувач властник проєкту.']);
        }

        if($project->users()->where('user_id', $user->id)->exists()){
            return redirect()->back()->withErrors(['email' => 'Користувач вже участник проєкту.']);
        }

        $project->users()->attach($user->id);
        return redirect()->back()->with('success', 'Користувач успішно доданий!');
    }
}
