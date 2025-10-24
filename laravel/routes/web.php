<?php

use App\Http\Controllers\AvatarController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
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

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/main');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::get('/projects', [ProjectController::class, 'index'])->middleware('auth')->name('projects');
Route::get('/project/show/{project}', [ProjectController::class, 'show'])->middleware('auth')->name('project.show');
Route::get('/project/create', [ProjectController::class, 'create'])->middleware('auth')->name('project.create');
Route::post('/project/create', [ProjectController::class, 'store'])->middleware('auth')->name('project.store');
Route::get('/project/{project}/edit', [ProjectController::class, 'edit'])->middleware('auth')->name('project.edit');
Route::put('/project/{project}/edit', [ProjectController::class, 'update'])->middleware('auth')->name('project.update');
Route::post('/project/{project}/add', [ProjectController::class, 'add'])->middleware('auth')->name('project.add');
Route::delete('/project/{project}/delete', [ProjectController::class, 'destroy'])->middleware('auth')->name('project.destroy');

Route::get('/users', [UserController::class, 'index'])->middleware('auth')->name('users');
Route::get('/users/{user}', [UserController::class, 'show'])->middleware('auth')->name('users.show');
