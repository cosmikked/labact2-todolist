<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskListController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/test', function () {
    return view('tasks.index');
});

Route::middleware(['guest'])->group(function() {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});


Route::middleware(['auth.check'])->group(function(){
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // preloads all task lists and tasks of first list 
    Route::get('/tasks', [TaskListController::class, 'index'])->name('tasks.index');

    // task lists fetch api endpoints used for data manipulation
    Route::post('/taskLists', [TaskListController::class, 'store'])->name('tasksLists.store');
    Route::get('/taskLists/{id}/tasks', [TaskListController::class, 'getTasks'])->name('tasksLists.getTasks');
    Route::patch('/taskLists/{id}/edit', [TaskListController::class, 'update'])->name('taskLists.update');
    Route::delete('/taskLists/{id}/delete', [TaskListController::class, 'destroy'])->name('taskLists.delete');

    // tasks fetch api endpoints used for data manipulation
    Route::post('/taskLists/{id}/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');
    Route::patch('taskLists/{listId}/tasks/{taskId}/edit', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('taskLists/{listId}/tasks/{id}/delete', [TaskController::class, 'destroy'])->name('tasks.delete');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
