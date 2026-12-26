<?php

use App\Http\Controllers\Admin\CompetitionCategoryController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\LecturerController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\PlacementController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Student\AchievementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('faculties', FacultyController::class)->except('show');
    Route::resource('study-programs', StudyProgramController::class)->except('show');
    Route::resource('levels', LevelController::class)->except('show');
    Route::resource('categories', CompetitionCategoryController::class)->except('show');
    Route::resource('placements', PlacementController::class)->except('show');
    Route::resource('lecturers', LecturerController::class)->except('show');
});

Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::resource('achievements', AchievementController::class)->only(['index', 'create', 'store', 'show']);
});
