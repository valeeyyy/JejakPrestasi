<?php

use App\Http\Controllers\Admin\CompetitionCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\LecturerController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\PlacementController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Student\AchievementController;
use App\Http\Controllers\Student\ExperienceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('faculties', FacultyController::class)->except('show');
    Route::resource('study-programs', StudyProgramController::class)->except('show');
    Route::resource('levels', LevelController::class)->except('show');
    Route::resource('categories', CompetitionCategoryController::class)->except('show');
    Route::resource('placements', PlacementController::class)->except('show');
    Route::resource('lecturers', LecturerController::class)->except('show');
    Route::resource('verifications', VerificationController::class)
        ->only(['index', 'show', 'update'])
        ->parameters(['verifications' => 'achievement']);
});

Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::resource('achievements', AchievementController::class);
    Route::get('achievements/{achievement}/experience', [ExperienceController::class, 'edit'])->name('experience.edit');
    Route::put('achievements/{achievement}/experience', [ExperienceController::class, 'update'])->name('experience.update');
    Route::post('achievements/{achievement}/experience/paraphrase', [ExperienceController::class, 'paraphrase'])
        ->middleware('throttle:10,60')
        ->name('experience.paraphrase');
});
