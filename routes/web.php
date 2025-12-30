<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\IdeController;
use App\Http\Controllers\ProgrammerController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__ . '/settings.php';

Route::middleware(['auth','verified'])->group(function () {
    // Everything inside here requires logging in
    Route::resource('/programmers', ProgrammerController::class);
    Route::resource('/students', StudentController::class);
    Route::resource('/courses', CourseController::class);
    // Route::resource('/ides', IdeController::class);

    Route::prefix('students/{student}')->group(function () {
        Route::put('/courses', [StudentController::class, 'updateCourses'])->name('students.updateCourses');
        Route::put('/ides', [StudentController::class, 'updateIdes'])->name('students.updateIdes');
    });

    Route::resource('/posts',PostController::class);
    Route::get('/feed', [PostController::class, 'publicFeed'])->name('posts.feed');
    Route::put('/posts/{post}/submit', [PostController::class, 'submit'])->name('posts.submit');
    Route::put('/posts/{post}/ready', [PostController::class, 'updateStatusToReady'])->name('posts.ready');
    Route::put('/posts/{post}/publish', [PostController::class, 'publish'])->name('posts.publish');
});

Route::middleware(['auth', 'verified', 'can:admin-only'])->group(function () {
    Route::resource('/ides', IdeController::class);
});
