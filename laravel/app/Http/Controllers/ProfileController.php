<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class ProfileController extends Controller
{
    //
    function show(){
        return view('profile/show');
    }
    function edit(){
        return view('profile/edit');
    }
    function update(UpdateProfileRequest $request){
        $validatedData = $request->validated();
        $user = auth()->user();

        $user->update($validatedData);

        return redirect()->back()->with('status', 'Профіль успішно оновлено!');
    }
    function destroy(Request $request){
        $request->validate([
            'password' => 'required|string',
        ]);
        $user = $request->user();
        if(!Hash::check($request->password,$user->password)){
            return redirect()->back()->withErrors(['password' => 'Введено невірний пароль.']);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        auth()->logout();
        return redirect('/')->with('status', 'Ваш аккаунт успішно видалено.');
    }
}
