<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function index()
    {
        $users = User::all();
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
