<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class FileService
{
    public function deleteFile(?string $path, string $disk = 'public') : void{
        if($path){
            Storage::disk($disk)->delete($path);
        }
    }
    public function storeImage($file): string
    {
        return $file->store('images', 'public');
    }
    public function storeAvatar($file): string
    {
        return $file->store('avatars', 'public');
    }
}
