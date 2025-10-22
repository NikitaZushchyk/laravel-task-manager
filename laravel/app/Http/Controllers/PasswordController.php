<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    //
    function updatePassword(Request $request){
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
            'current_password' => 'required|string|min:8',
        ]);
        $user = $request->user();
        if(!Hash::check($request->current_password,$user->password)){
            return redirect()->back()->withErrors(['current_password' => 'Введено невірний пароль.']);
        }
        $user->update(['password' => Hash::make($request->password)]);
        return redirect()->back()->with('status', 'Парольь успішно оновлено!');
    }
}
