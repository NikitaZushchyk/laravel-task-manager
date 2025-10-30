<?php

namespace App\Http\Controllers;

use App\Facades\UserRepositoryFacade;
use App\Models\User;

class UserController extends Controller
{
    //
    function index()
    {
        $users = UserRepositoryFacade::getAll();
        return view('users.users', compact('users'));
    }
    function show(User $user)
    {
        if ($user->id  == auth()->id()){
            return redirect()->route('profile');
        }
        return view('users.show', compact('user'));
    }
}
