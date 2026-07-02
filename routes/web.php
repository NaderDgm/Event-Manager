<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ParticipationController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }
    return redirect('/evenements');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});


Route::get('/evenements', [EvenementController::class, 'index'])->name('evenements.index');
Route::get('/evenements/search', [EvenementController::class, 'search'])->name('evenements.search');
Route::middleware('auth')->group(function () {
    Route::get('/evenements/create', [EvenementController::class, 'create'])->name('evenements.create');
    Route::post('/evenements', [EvenementController::class, 'store'])->name('evenements.store');
    Route::get('/evenements/{evenement}', [EvenementController::class, 'show'])->name('evenements.show');
    Route::get('/evenements/{evenement}/edit', [EvenementController::class, 'edit'])->name('evenements.edit');
    Route::put('/evenements/{evenement}', [EvenementController::class, 'update'])->name('evenements.update');
    Route::delete('/evenements/{evenement}', [EvenementController::class, 'destroy'])->name('evenements.destroy');
    Route::get('/my-events', [EvenementController::class, 'myEvents'])->name('my-events');
});


Route::middleware('auth')->group(function () {
    Route::post('/participations/{evenement}/register', [ParticipationController::class, 'register'])->name('participations.register');
    Route::post('/participations/{participation}/cancel', [ParticipationController::class, 'cancel'])->name('participations.cancel');
    Route::get('/my-participations', [ParticipationController::class, 'myParticipations'])->name('my-participations');
    Route::get('/evenements/{evenement}/participants', [ParticipationController::class, 'eventParticipants'])->name('evenements.participants');
    Route::get('/evenements/{evenement}/statistics', [ParticipationController::class, 'statistics'])->name('evenements.statistics');
});


Route::middleware('auth')->group(function () {
    Route::get('/evaluations/{evenement}/create', [EvaluationController::class, 'create'])->name('evaluations.create');
    Route::post('/evaluations/{evenement}', [EvaluationController::class, 'store'])->name('evaluations.store');
    Route::get('/evenements/{evenement}/evaluations', [EvaluationController::class, 'eventEvaluations'])->name('evaluations.index');
});

