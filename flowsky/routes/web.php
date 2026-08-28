<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\MyTasksController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NoteReactionController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ProjectMemberController;

Route::get('/', function () {
    return view('welcome');
});

// Requis par les contrôleurs Auth (Breeze) qui redirigent vers route('dashboard')
// après connexion / vérification d'email / confirmation de mot de passe.
// On redirige simplement vers la page d'accueil connectée (liste des projets).
Route::redirect('/dashboard', '/projects')->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('projects', ProjectController::class);

    Route::post('/projects/{project}/invitations', [InvitationController::class, 'store'])
        ->name('invitations.store');

    Route::post('/notes/{note}/reactions', [NoteReactionController::class, 'toggle'])
    ->name('notes.reactions.toggle');
    Route::resource('projects.tasks', TaskController::class)->shallow();
    Route::get('/projects/{project}/kanban', [TaskController::class, 'kanban'])->name('projects.kanban');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])
        ->name('tasks.updateStatus');

    Route::get('/my-tasks', [MyTasksController::class, 'index'])->name('my-tasks.index');

     Route::post('/tasks/{task}/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');

    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
        ->name('notifications.markAllRead');

    Route::get('/activity', [ActivityController::class, 'index'])->name('activity.index');
     
    Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])
        ->name('notifications.open');
    
        Route::get('/my-tasks/kanban', [MyTasksController::class, 'kanban'])->name('my-tasks.kanban');
            Route::delete('/projects/{project}/members/{user}', [ProjectMemberController::class, 'destroy'])
        ->name('projects.members.destroy');

    Route::post('/projects/{project}/leave', [ProjectMemberController::class, 'leave'])
        ->name('projects.leave');
    });

Route::get('/invitations/{token}', [InvitationController::class, 'accept'])
    ->name('invitations.accept');

require __DIR__.'/auth.php';