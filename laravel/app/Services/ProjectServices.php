<?php

namespace App\Services;

use App\Events\UserAddedToProject;
use App\Events\UserKickedFromProject;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;

class ProjectServices
{
    public function __construct(private FileService $fileService)
    {}

    public function indexDashboard(){
        $user = auth()->user();

        $cacheKey = "user.{$user->id}.projects_dashboard";

        $ttl = now()->addHours(2);

        return cache()->remember($cacheKey, $ttl, function () use ($user) {
            return [
                'ownedProjects'       => Project::ownedBy($user)->get(),
                'participatingProjects' => Project::participatingIn($user)->get(),
            ];
        });
    }
    public function createProject(array $validatedData, ?UploadedFile $imageFile) : Project
    {
        $path = null;
        if ($imageFile) {
            $path = $this->fileService->storeImage($imageFile);
        }
        return Project::create([
            'user_id' => auth()->user()->id,
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'image' => $path
        ]);
    }
    public function showProject(Project $project){
        $cacheKey = "project.{$project->id}.show";
        $ttl = now()->addHours(2);

        return cache()->remember($cacheKey, $ttl, function () use ($project) {
            $project->load('tasks', 'users');

            return $project;
        });
    }
    public function updateProject(Project $project, array $validated, ?UploadedFile $imageFile) : Project{
        $dataToUpdate = [
            'title' => $validated['title'],
            'description' => $validated['description'],
        ];
        $oldImagePath = null;

        if ($imageFile) {

            if ($project->image) {
                $oldImagePath = $project->image;
            }
            $path = $this->fileService->storeImage($imageFile);

            $dataToUpdate['image'] = $path;
        }
        $project->update($dataToUpdate);

        if ($oldImagePath) {
            $this->fileService->deleteFile($oldImagePath);
        }
        return $project;
    }
    public function deleteProject(Project $project){
        if ($project->image) {
            $this->fileService->deleteFile($project->image);
        }
        $project->delete();
    }
    public function addUser(Project $project, array $validatedData)
    {
        $user = User::where('email', $validatedData['email'])->firstOrFail();
        $project->users()->attach($user->id);
        Cache::forget("project.{$project->id}.show");
        Cache::forget("user.{$user->id}.projects_dashboard");
        UserAddedToProject::dispatch($project, $user,auth()->user());
    }
    public function kickUser(Project $project, User $user){
        $project->users()->detach($user);
        Cache::forget("project.{$project->id}.show");
        Cache::forget("user.{$user->id}.projects_dashboard");
        UserKickedFromProject::dispatch($project, $user,auth()->user());
    }
}
