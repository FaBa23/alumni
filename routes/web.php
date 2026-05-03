<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfilKarierController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\AdminJobController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\AdminForumController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'check.status'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profil-karier', [ProfilKarierController::class, 'edit'])
        ->name('profil.karier');
    Route::post('/profil-karier', [ProfilKarierController::class, 'update'])
        ->name('profil.karier.update');

    Route::get('/lowongan', [JobVacancyController::class, 'index'])->name('lowongan.index');
    Route::get('/lowongan/create', [JobVacancyController::class, 'create'])->name('lowongan.create');
    Route::post('/lowongan', [JobVacancyController::class, 'store'])->name('lowongan.store');

    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::get('/forum/{id}', [ForumController::class, 'show'])->name('forum.show');

    Route::post('/forum/{id}/comment', [CommentController::class, 'store'])->name('forum.comment.store');
    Route::post('/forum/{id}/report', [ReportController::class, 'store'])->name('forum.report.store');
    Route::post('/forum/{id}/like', [LikeController::class, 'toggle'])->name('forum.like.toggle');

    Route::get('/cari-alumni', [UserController::class, 'search'])
    ->name('alumni.search');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/users/{id}/approve', [UserController::class, 'approve'])->name('admin.approve');
    Route::post('/users/{id}/reject', [UserController::class, 'reject'])->name('admin.reject');
    Route::get('/users/{id}', [UserController::class, 'show'])
    ->name('admin.users.show');

    Route::get('/lowongan', [AdminJobController::class, 'index'])->name('admin.lowongan');
    Route::post('/lowongan/{id}/approve', [AdminJobController::class, 'approve'])->name('admin.lowongan.approve');
    Route::post('/lowongan/{id}/reject', [AdminJobController::class, 'reject'])->name('admin.lowongan.reject');

    Route::get('/forum', [AdminForumController::class, 'index'])
    ->name('admin.forum.index');
    Route::post('/forum/{id}/delete', [AdminForumController::class, 'delete'])
        ->name('admin.forum.delete');
    Route::post('/report/{id}/resolve', [AdminForumController::class, 'resolve'])
        ->name('admin.report.resolve');
});

require __DIR__.'/auth.php';
