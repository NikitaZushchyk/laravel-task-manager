<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
}
