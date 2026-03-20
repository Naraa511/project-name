<?php
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserManagementController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/programs', function () {
    return view('layouts.university.programs');
})->name('programs');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('schools', SchoolController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('users', UserManagementController::class);
    Route::get('/schools/{school}/departments', [DepartmentController::class, 'bySchool'])
        ->name('schools.departments');
});
Route::middleware(['auth', 'admin'])->get('/admin', function () {
    return view('dashboards.admin');
})->name('admin.dashboard');

Route::middleware(['auth', 'teacher'])->get('/teacher', function () {
    return view('dashboards.teacher');
})->name('teacher.dashboard');
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role?->name === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role?->name === 'teacher') {
        return redirect()->route('teacher.dashboard');
    }

    abort(403);
})->name('dashboard');

require __DIR__.'/auth.php';
