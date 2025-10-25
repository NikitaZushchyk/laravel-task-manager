<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    //
    function index(){
        return view('auth/login');
    }
    function login(LoginRequest $req){
        $credentials = $req->validated();

        $islogin = auth()->attempt($credentials);

        if($islogin){
            $req->session()->regenerate();

            return redirect('/main');
        }

        return back()->with('fail','Wrong Email or Password');
    }
    function logout(Request $request){
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
