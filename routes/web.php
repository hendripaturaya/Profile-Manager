<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('landing');
})->name('landing');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard', [
        'users' => User::latest()->get()
    ]);
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE (USER LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| MEMBER LIST
|--------------------------------------------------------------------------
*/
Route::get('/members', function () {

    $query = User::query();

    // USER BIASA TIDAK MELIHAT ADMIN
    if (auth()->user()->role !== 'admin') {
        $query->where('role', '!=', 'admin');
    }

    return view('members.index', [
        'users' => $query->latest()->get()
    ]);

})->middleware('auth')->name('members.index');

/*
|--------------------------------------------------------------------------
| ADMIN EDIT & UPDATE USER
|--------------------------------------------------------------------------
*/
Route::get('/users/{user}/edit', [UserController::class, 'edit'])
    ->middleware(['auth', 'can:update,user'])
    ->name('users.edit');

Route::patch('/users/{user}', [UserController::class, 'update'])
    ->middleware(['auth', 'can:update,user'])
    ->name('users.update');

// Route::get('/users/{user}/edit', [UserController::class, 'edit'])
//     ->middleware('auth')
//     ->name('users.edit');

// Route::patch('/users/{user}', [UserController::class, 'update'])
//     ->middleware('auth')
//     ->name('users.update');

/*
|--------------------------------------------------------------------------
| DELETE USER (ADMIN / OWNER)
|--------------------------------------------------------------------------
*/
Route::delete('/users/{user}', [UserController::class, 'destroy'])
    ->middleware('auth')
    ->name('users.destroy');

/*
|--------------------------------------------------------------------------
| PROFILE USER LAIN (READ ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/user/{user}', function (User $user) {
    return view('profile.user', compact('user'));
})->middleware('auth')->name('profile.user');

/*
|--------------------------------------------------------------------------
| AUTH (BREEZE)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
