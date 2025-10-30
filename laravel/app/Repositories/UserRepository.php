<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

class UserRepository
{
    public function getAll(){
        $users = Cache::remember('user:all', 3600, function () {
            return User::all();
        });
        return $users;
    }
}
