<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //
    function show(){
        return view('profile/show');
    }
    function edit(){
        return view('profile/edit');
    }
    function delete(){
        return view('welcome');
    }
}
