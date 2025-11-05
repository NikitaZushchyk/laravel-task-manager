<?php

use App\Http\Controllers\AvatarController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\GoogleLoginController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/auth/google/callback', [GoogleLoginController::class, 'callback'])->name('google.callback');
    Route::get('/auth/google/redirect', [GoogleLoginController::class, 'redirect'])->name('google.redirect');

    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/main', function () {
        return view('main');
    });
    Route::get('/notification', [NotificationController::class, 'index'])->name('notification');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('profile');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/edit', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/delete', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
    Route::patch('/password/update', [PasswordController::class, 'updatePassword'])->name('password.update');

    Route::patch('avatar/update', [AvatarController::class, 'updateAvatar'])->name('avatar.update');
    Route::delete('/avatar/destroy', [AvatarController::class, 'destroyAvatar'])->name('avatar.destroy');

    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/main');
    })->middleware(['signed'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware(['throttle:6,1'])->name('verification.send');

    Route::prefix('project')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('projects');
        Route::get('/show/{project}', [ProjectController::class, 'show'])->name('project.show');
        Route::get('/create', [ProjectController::class, 'create'])->name('project.create');
        Route::post('/create', [ProjectController::class, 'store'])->name('project.store');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->name('project.edit');
        Route::put('/{project}/edit', [ProjectController::class, 'update'])->name('project.update');
        Route::post('/{project}/add', [ProjectController::class, 'add'])->name('project.add');
        Route::delete('/{project}/kick/{user}', [ProjectController::class, 'kick'])->scopeBindings()->name('project.kick');
        Route::delete('/{project}/delete', [ProjectController::class, 'destroy'])->name('project.destroy');
        Route::prefix('{project}/task')->scopeBindings()->group(function () {
           Route::get('/show/{task}', [TaskController::class, 'show'])->name('task.show');
           Route::get('/create', [TaskController::class, 'create'])->name('task.create');
           Route::post('/create', [TaskController::class, 'store'])->name('task.store');
           Route::get('/{task}/edit', [TaskController::class, 'edit'])->name('task.edit');
           Route::put('/{task}/edit', [TaskController::class, 'update'])->name('task.update');
           Route::delete('/{task}/delete', [TaskController::class, 'destroy'])->name('task.destroy');
           Route::post('/{task}/add', [TaskController::class, 'add'])->name('task.add');
           Route::delete('/{task}/kick/{user}', [TaskController::class, 'kick'])->scopeBindings()->name('task.kick');
           Route::post('/{task}/comment/add', [CommentController::class, 'store'])->name('comment.store');
           Route::delete('/{task}/comment/delete/{comment}', [CommentController::class, 'delete'])->scopeBindings()->name('comment.delete');
        });
    });

    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
});
