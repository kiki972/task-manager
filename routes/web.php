<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

// Routes publiques
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes d'authentification
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Routes protégées
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Projets
    Route::resource('projects', ProjectController::class);
    
    // Tâches
    Route::post('/tasks/{task}/move', [TaskController::class, 'move'])->name('tasks.move');
    Route::post('/tasks/{task}/comment', [TaskController::class, 'comment'])->name('tasks.comment');
    Route::resource('tasks', TaskController::class)->except(['index']);
    
    // Routes pour les boards (via projets)
    Route::post('/boards/{board}/tasks', [TaskController::class, 'store'])->name('boards.tasks.store');
    Route::get('/boards/{board}/tasks/create', [TaskController::class, 'create'])->name('boards.tasks.create');
});
