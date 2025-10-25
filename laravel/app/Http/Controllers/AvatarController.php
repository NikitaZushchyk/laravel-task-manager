<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAvatarRequest;
use Illuminate\Http\Request;
use App\Services\FileService;

class AvatarController extends Controller
{
    public function __construct(
        private FileService $fileService
    ) {}
    //
    function updateAvatar(UpdateAvatarRequest $request){
        $validatedData = $request->validated();

        $file =  $validatedData['avatar'];

        $path = $this->fileService->storeAvatar($file);
        $user = auth()->user();
        $oldAvatarPath = $user->avatar;
        $user->update(['avatar' => $path]);

        $this->fileService->deleteFile($oldAvatarPath);

        return redirect()->back()->with('status', 'Аватар успішно оновлено!');
    }

    function destroyAvatar(Request $request)
    {
        $user = $request->user();

        if ($user->avatar) {

            $oldAvatarPath = $user->avatar;

            $user->update(['avatar' => null]);

            $this->fileService->deleteFile($oldAvatarPath);
        }

        return redirect()->back()->with('status', 'Аватар успішно видалено!');
    }
}
