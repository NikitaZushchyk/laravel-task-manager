<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    //
    function updatePassword(UpdatePasswordRequest $request){
        $user = $request->user();
        if(!Hash::check($request->current_password,$user->password)){
            return redirect()->back()->withErrors(['current_password' => 'Введено невірний пароль.']);
        }
        $user->update(['password' => Hash::make($request->password)]);
        return redirect()->back()->with('status', 'Пароль успішно оновлено!');
    }
}
