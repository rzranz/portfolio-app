<?php

use App\Models\Project;
use App\Models\Technology;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\Experience;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\CustomLoginController;

Route::post('admin/login', [CustomLoginController::class, 'store'])->name('admin.login.submit');
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'projects' => Project::with('technologies')->latest()->get(),
        'technologies' => Technology::all(),
        'experiences' => Experience::orderBy('start_date', 'desc')->get(),
    ]);
})->name('home');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Add POST route for admin/login
Route::post('admin/login', [AuthenticatedSessionController::class, 'store'])->name('admin.login.submit');

require __DIR__.'/auth.php';