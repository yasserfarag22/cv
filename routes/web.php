<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CVController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonalInfoController;
use App\Http\Controllers\WorkExperienceController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReferenceController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ATSController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes (Laravel Breeze)
require __DIR__.'/auth.php';

// Protected Routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CV Management
    Route::prefix('cv')->name('cv.')->group(function () {
        Route::get('/', [CVController::class, 'index'])->name('index');
        Route::get('/create', [CVController::class, 'create'])->name('create');
        Route::post('/', [CVController::class, 'store'])->name('store');

        Route::middleware('cv.owner')->group(function () {
            Route::get('/{cv:slug}', [CVController::class, 'show'])->name('show');
            Route::get('/{cv:slug}/edit', [CVController::class, 'edit'])->name('edit');
            Route::put('/{cv:slug}', [CVController::class, 'update'])->name('update');
            Route::delete('/{cv:slug}', [CVController::class, 'destroy'])->name('destroy');
            Route::get('/{cv:slug}/preview', [CVController::class, 'preview'])->name('preview');
            Route::post('/{cv:slug}/duplicate', [CVController::class, 'duplicate'])->name('duplicate');

            // Personal Info
            Route::put('/{cv:slug}/personal-info', [PersonalInfoController::class, 'update'])
                ->name('personal-info.update');

            // Work Experience
            Route::post('/{cv:slug}/experience', [WorkExperienceController::class, 'store'])
                ->name('experience.store');
            Route::put('/{cv:slug}/experience/{experience}', [WorkExperienceController::class, 'update'])
                ->name('experience.update');
            Route::delete('/{cv:slug}/experience/{experience}', [WorkExperienceController::class, 'destroy'])
                ->name('experience.destroy');

            // Education
            Route::post('/{cv:slug}/education', [EducationController::class, 'store'])
                ->name('education.store');
            Route::put('/{cv:slug}/education/{education}', [EducationController::class, 'update'])
                ->name('education.update');
            Route::delete('/{cv:slug}/education/{education}', [EducationController::class, 'destroy'])
                ->name('education.destroy');

            // Skills
            Route::post('/{cv:slug}/skill', [SkillController::class, 'store'])
                ->name('skill.store');
            Route::put('/{cv:slug}/skill/{skill}', [SkillController::class, 'update'])
                ->name('skill.update');
            Route::delete('/{cv:slug}/skill/{skill}', [SkillController::class, 'destroy'])
                ->name('skill.destroy');

            // Certifications
            Route::post('/{cv:slug}/certification', [CertificationController::class, 'store'])
                ->name('certification.store');
            Route::put('/{cv:slug}/certification/{certification}', [CertificationController::class, 'update'])
                ->name('certification.update');
            Route::delete('/{cv:slug}/certification/{certification}', [CertificationController::class, 'destroy'])
                ->name('certification.destroy');

            // Languages
            Route::post('/{cv:slug}/language', [LanguageController::class, 'store'])
                ->name('language.store');
            Route::put('/{cv:slug}/language/{language}', [LanguageController::class, 'update'])
                ->name('language.update');
            Route::delete('/{cv:slug}/language/{language}', [LanguageController::class, 'destroy'])
                ->name('language.destroy');

            // Projects
            Route::post('/{cv:slug}/project', [ProjectController::class, 'store'])
                ->name('project.store');
            Route::put('/{cv:slug}/project/{project}', [ProjectController::class, 'update'])
                ->name('project.update');
            Route::delete('/{cv:slug}/project/{project}', [ProjectController::class, 'destroy'])
                ->name('project.destroy');

            // References
            Route::post('/{cv:slug}/reference', [ReferenceController::class, 'store'])
                ->name('reference.store');
            Route::put('/{cv:slug}/reference/{reference}', [ReferenceController::class, 'update'])
                ->name('reference.update');
            Route::delete('/{cv:slug}/reference/{reference}', [ReferenceController::class, 'destroy'])
                ->name('reference.destroy');

            // Export
            Route::get('/{cv:slug}/export/pdf', [ExportController::class, 'pdf'])
                ->name('export.pdf');
            Route::get('/{cv:slug}/export/word', [ExportController::class, 'word'])
                ->name('export.word');
            Route::get('/{cv:slug}/print', [ExportController::class, 'print'])
                ->name('print');

            // ATS Score
            Route::get('/{cv:slug}/ats-score', [ATSController::class, 'checkScore'])
                ->name('ats.score');
            Route::get('/{cv:slug}/optimization-tips', [ATSController::class, 'optimizationTips'])
                ->name('ats.tips');
        });
    });

    // ATS Keywords Analyzer (doesn't require CV)
    Route::post('/cv/analyze-keywords', [ATSController::class, 'analyzeKeywords'])
        ->name('cv.analyze-keywords');
});
