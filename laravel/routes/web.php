<?php

use App\Http\Controllers\AvatarController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/main', function () {
    return view('main');
})->middleware('auth');

Route::get('/register', [RegisterController::class, 'create']);
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');;

Route::get('/profile', [ProfileController::class, 'show'])->middleware('auth')->name('profile');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->middleware('auth')->name('profile.edit');
Route::patch('/profile/edit', [ProfileController::class, 'update'])->middleware('auth')->name('profile.update');
Route::delete('/profile/delete', [ProfileController::class, 'destroy'])->middleware('auth')->name('profile.destroy');

Route::patch('/password/update', [PasswordController::class, 'updatePassword'])->middleware('auth')->name('password.update');

Route::patch('avatar/update', [AvatarController::class, 'updateAvatar'])->middleware('auth')->name('avatar.update');
Route::delete('/avatar/destroy', [AvatarController::class, 'destroyAvatar'])->middleware('auth')->name('avatar.destroy');
