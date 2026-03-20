<?php
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserManagementController;

Route::view('/training', 'layouts.university.training');

Route::get('/programs-list', [ProgramController::class, 'programList'])
    ->name('programs.list');
    
Route::get('/programs-list', [ProgramController::class, 'programList'])
    ->name('programs.list');
// Route::get('/programs-list', [ProgramController::class, 'programList'])
//     ->name('programs.list');

Route::get('/departments/{department}', [DepartmentController::class, 'show'])
    ->name('departments.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/programs-list', [ProgramController::class, 'programList'])->name('programs.list');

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
    
    
    Route::get('/programs', [ProgramController::class, 'adminIndex'])->name('programs.index');
    Route::get('/programs/create', [ProgramController::class, 'adminCreate'])->name('programs.create');
    Route::post('/programs', [ProgramController::class, 'adminStore'])->name('programs.store');

    Route::get('/programs/{program}/edit', [ProgramController::class, 'adminEdit'])->name('programs.edit');
    Route::put('/programs/{program}', [ProgramController::class, 'adminUpdate'])->name('programs.update');
    Route::delete('/programs/{program}', [ProgramController::class, 'adminDestroy'])->name('programs.destroy');
});

Route::middleware(['auth', 'teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/programs', [ProgramController::class, 'teacherIndex'])->name('programs.index');
    Route::get('/programs/create', [ProgramController::class, 'teacherCreate'])->name('programs.create');
    Route::post('/programs', [ProgramController::class, 'teacherStore'])->name('programs.store');
    Route::get('/programs/{program}/edit', [ProgramController::class, 'teacherEdit'])->name('programs.edit');
    Route::put('/programs/{program}', [ProgramController::class, 'teacherUpdate'])->name('programs.update');
    Route::delete('/programs/{program}', [ProgramController::class, 'teacherDestroy'])->name('programs.destroy');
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
