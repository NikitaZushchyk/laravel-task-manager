<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    //
    function index(){
        return view('auth/login');
    }
    function login(Request $req){
        $req->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);
        $islogin = auth()->attempt($req->only('email','password'));
        if($islogin){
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
