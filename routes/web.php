<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\DepartmentMenuController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsTypeController;
/*
|--------------------------------------------------------------------------
| Public routes (no login required)
|--------------------------------------------------------------------------
*/
Route::view('/', 'layouts.university.training')->name('home');

Route::get('/news/{news}', [NewsController::class, 'show'])->name('news.show');

Route::get('/news/type/{newsType}', [NewsController::class, 'byType'])
    ->name('news.byType');
//их сургуулийн сургалт цэс дээр хөтөлбөрүүдийн жагсаалт
Route::get('/programs-list', [ProgramController::class, 'programList'])
    ->name('programs.list');

// Public department page (no auth)
Route::get('/departments/{department}', [DepartmentController::class, 'publicShow'])
    ->name('departments.public.show');
 
Route::get('/departments/{department}/menu/{menu}', [DepartmentMenuController::class, 'showContent'])
    ->name('departments.menu.show');

// тэнхимүүдийн веб дээрх хөтөлбөрүүдийн дэлгэрэнгүй харуулах хэсэг 
Route::get('/programs/{program}', [ProgramController::class, 'show'])
    ->name('programs.show');
/*
|--------------------------------------------------------------------------
| Authenticated routes (any logged-in user)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Route::resource('department-menus', DepartmentMenuController::class);
    
    // Dashboard redirect by role
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role?->name === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role?->name === 'teacher') {
            return redirect()->route('teacher.dashboard');
        }

        abort(403);
    })->name('dashboard');
    Route::resource('department-menus', DepartmentMenuController::class);
});
    
Route::middleware('auth')->get('/api/schools/{school}/departments', [DepartmentController::class, 'bySchool'])
            ->name('api.schools.departments');
            
Route::middleware('auth')->get(
    '/api/departments/{department}/parent-menus',
    [DepartmentMenuController::class, 'parentMenusByDepartment']
)->name('api.departments.parent-menus');

/*
|--------------------------------------------------------------------------
| Admin routes (auth + admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin dashboards
        Route::get('/', function () {
            return view('dashboards.admin');
        })->name('dashboard');

        // CRUD resources
        Route::resource('schools', SchoolController::class);
        Route::resource('departments', DepartmentController::class);

        // Users management
        Route::resource('users', UserManagementController::class);

        // Programs (admin custom methods)
        Route::get('/programs', [ProgramController::class, 'adminIndex'])->name('programs.index');
        Route::get('/programs/create', [ProgramController::class, 'adminCreate'])->name('programs.create');
        Route::post('/programs', [ProgramController::class, 'adminStore'])->name('programs.store');
        Route::get('/programs/{program}/edit', [ProgramController::class, 'adminEdit'])->name('programs.edit');
        Route::put('/programs/{program}', [ProgramController::class, 'adminUpdate'])->name('programs.update');
        Route::delete('/programs/{program}', [ProgramController::class, 'adminDestroy'])->name('programs.destroy');

        
        Route::get('/news-types', [NewsTypeController::class, 'adminIndex'])->name('news-types.index');
        Route::get('/news-types/create', [NewsTypeController::class, 'adminCreate'])->name('news-types.create');
        Route::post('/news-types', [NewsTypeController::class, 'adminStore'])->name('news-types.store');
        Route::get('/news-types/{newsType}/edit', [NewsTypeController::class, 'adminEdit'])->name('news-types.edit');
        Route::put('/news-types/{newsType}', [NewsTypeController::class, 'adminUpdate'])->name('news-types.update');
        Route::delete('/news-types/{newsType}', [NewsTypeController::class, 'adminDestroy'])->name('news-types.destroy');




        Route::get('/news', [NewsController::class, 'adminIndex'])->name('news.index');
        Route::get('/news/create', [NewsController::class, 'adminCreate'])->name('news.create');
        Route::post('/news', [NewsController::class, 'adminStore'])->name('news.store');
        Route::get('/news/{news}/edit', [NewsController::class, 'adminEdit'])->name('news.edit');
        Route::put('/news/{news}', [NewsController::class, 'adminUpdate'])->name('news.update');
        Route::delete('/news/{news}', [NewsController::class, 'adminDestroy'])->name('news.destroy');
    });


/*
|--------------------------------------------------------------------------
| Teacher routes (auth + teacher)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        // Teacher dashboard
        Route::get('/', function () {
            return view('dashboards.teacher');
        })->name('dashboard');
        // Programs (teacher)
        Route::get('/programs', [ProgramController::class, 'teacherIndex'])->name('programs.index');
        Route::get('/programs/create', [ProgramController::class, 'teacherCreate'])->name('programs.create');
        Route::post('/programs', [ProgramController::class, 'teacherStore'])->name('programs.store');
        Route::get('/programs/{program}/edit', [ProgramController::class, 'teacherEdit'])->name('programs.edit');
        Route::put('/programs/{program}', [ProgramController::class, 'teacherUpdate'])->name('programs.update');
        Route::delete('/programs/{program}', [ProgramController::class, 'teacherDestroy'])->name('programs.destroy');


        Route::get('/news-types', [NewsTypeController::class, 'teacherIndex'])->name('news-types.index');
        Route::get('/news-types/create', [NewsTypeController::class, 'teacherCreate'])->name('news-types.create');
        Route::post('/news-types', [NewsTypeController::class, 'teacherStore'])->name('news-types.store');
        Route::get('/news-types/{newsType}/edit', [NewsTypeController::class, 'teacherEdit'])->name('news-types.edit');
        Route::put('/news-types/{newsType}', [NewsTypeController::class, 'teacherUpdate'])->name('news-types.update');
        Route::delete('/news-types/{newsType}', [NewsTypeController::class, 'teacherDestroy'])->name('news-types.destroy');
    
    
        Route::get('/news', [NewsController::class, 'teacherIndex'])->name('news.index');
        Route::get('/news/create', [NewsController::class, 'teacherCreate'])->name('news.create');
        Route::post('/news', [NewsController::class, 'teacherStore'])->name('news.store');
        Route::get('/news/{news}/edit', [NewsController::class, 'teacherEdit'])->name('news.edit');
        Route::put('/news/{news}', [NewsController::class, 'teacherUpdate'])->name('news.update');
        Route::delete('/news/{news}', [NewsController::class, 'teacherDestroy'])->name('news.destroy');   
        });

require __DIR__.'/auth.php';