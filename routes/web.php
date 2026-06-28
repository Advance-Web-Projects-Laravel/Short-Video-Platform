<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



use App\Http\Controllers\VideoController;

Route::get('/upload', [VideoController::class, 'create'])->middleware('auth');
Route::post('/upload', [VideoController::class, 'store'])->middleware('auth');
Route::get('/videos', [VideoController::class, 'index'])->middleware('auth');
Route::post('/videos/{video}/like', [VideoController::class, 'like'])
    ->middleware('auth');
Route::post('/videos/{video}/comment', [CommentController::class, 'store'])
    ->middleware('auth');
Route::get('/profile/{user}', function (\App\Models\User $user) {
    return view('profile.show', compact('user'));
})->middleware('auth');
require __DIR__.'/auth.php';
