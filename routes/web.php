<?php

use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('faculties', FacultyController::class)->except('show');
    Route::resource('study-programs', StudyProgramController::class)->except('show');
});
