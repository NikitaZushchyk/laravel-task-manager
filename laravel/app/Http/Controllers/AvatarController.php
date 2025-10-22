<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AvatarController extends Controller
{
    //
    function updateAvatar(Request $request){
        $request->validate([
            'avatar' => 'required|image|mimes:png,jpg|max:2048',
        ]);
        $file =  $request->file('avatar');
        $path = $file->store('avatars', 'public');
        $user = auth()->user();
        $oldAvatarPath = $user->avatar;
        $user->update(['avatar' => $path]);

        if($oldAvatarPath){
            Storage::disk('public')->delete($oldAvatarPath);
        }

        return redirect()->back()->with('status', 'Аватар успішно оновлено!');
    }

    function destroyAvatar(Request $request)
    {
        $user = $request->user();

        if ($user->avatar) {

            $oldAvatarPath = $user->avatar;

            $user->update(['avatar' => null]);

            Storage::disk('public')->delete($oldAvatarPath);
        }

        return redirect()->back()->with('status', 'Аватар успішно видалено!');
    }
}
