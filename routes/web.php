<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CvBatchesController;
use App\Http\Controllers\CvsController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\SectionLibraryController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\PDFController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CV Batches
    Route::resource('cv-batches', CvBatchesController::class)->except(['create', 'edit']);

    // CVs nested under batches
    Route::prefix('cv-batches/{cvBatch}')->name('cv-batches.')->group(function () {
        Route::get('cvs', [CvsController::class, 'index'])->name('cvs.index');
        Route::get('cvs/create', [CvsController::class, 'create'])->name('cvs.create');
        Route::post('cvs', [CvsController::class, 'store'])->name('cvs.store');
        Route::get('cvs/{cv}/edit', [CvsController::class, 'edit'])->name('cvs.edit');
        Route::put('cvs/{cv}', [CvsController::class, 'update'])->name('cvs.update');
        Route::delete('cvs/{cv}', [CvsController::class, 'destroy'])->name('cvs.destroy');
        Route::post('cvs/{cv}/duplicate', [CvsController::class, 'duplicate'])->name('cvs.duplicate');
        Route::get('cvs/{cv}/preview', [CvsController::class, 'preview'])->name('cvs.preview');
        Route::post('cvs/{cv}/update-section', [CvsController::class, 'updateSection'])->name('cvs.update-section');
        Route::post('cvs/{cv}/import-master-data', [CvsController::class, 'importFromMasterData'])->name('cvs.import-master-data');
        Route::get('cvs/{cv}/pdf', [PDFController::class, 'generate'])->name('cvs.pdf');

        // Recruitment (Trello-like kanban)
        Route::get('recruitment', [RecruitmentController::class, 'show'])->name('recruitment.show');
        Route::post('recruitment/cvs/{cv}/move', [RecruitmentController::class, 'moveCv'])->name('recruitment.move-cv');
        Route::post('recruitment/reorder', [RecruitmentController::class, 'reorder'])->name('recruitment.reorder');
        Route::post('recruitment/stages', [RecruitmentController::class, 'storeStage'])->name('recruitment.stages.store');
        Route::put('recruitment/stages/{stage}', [RecruitmentController::class, 'updateStage'])->name('recruitment.stages.update');
        Route::delete('recruitment/stages/{stage}', [RecruitmentController::class, 'destroyStage'])->name('recruitment.stages.destroy');
        Route::post('recruitment/stages/reorder', [RecruitmentController::class, 'reorderStages'])->name('recruitment.stages.reorder');
    });

    // Templates
    Route::resource('templates', TemplateController::class)->except(['show']);

    // Section Library
    Route::get('section-library', [SectionLibraryController::class, 'index'])->name('section-library.index');
    Route::post('section-library', [SectionLibraryController::class, 'store'])->name('section-library.store');
    Route::get('section-library/{sectionLibrary}', [SectionLibraryController::class, 'show'])->name('section-library.show');
    Route::delete('section-library/{sectionLibrary}', [SectionLibraryController::class, 'destroy'])->name('section-library.destroy');
    Route::get('section-library/by-type/{sectionTypeId}', [SectionLibraryController::class, 'byType'])->name('section-library.by-type');

    // Master Data
    Route::prefix('master-data')->name('master-data.')->group(function () {
        Route::get('/', [MasterDataController::class, 'index'])->name('index');
        Route::post('projects', [MasterDataController::class, 'storeProject'])->name('projects.store');
        Route::put('projects/{project}', [MasterDataController::class, 'updateProject'])->name('projects.update');
        Route::delete('projects/{project}', [MasterDataController::class, 'destroyProject'])->name('projects.destroy');
        Route::post('certifications', [MasterDataController::class, 'storeCertification'])->name('certifications.store');
        Route::put('certifications/{certification}', [MasterDataController::class, 'updateCertification'])->name('certifications.update');
        Route::delete('certifications/{certification}', [MasterDataController::class, 'destroyCertification'])->name('certifications.destroy');
        Route::post('achievements', [MasterDataController::class, 'storeAchievement'])->name('achievements.store');
        Route::put('achievements/{achievement}', [MasterDataController::class, 'updateAchievement'])->name('achievements.update');
        Route::delete('achievements/{achievement}', [MasterDataController::class, 'destroyAchievement'])->name('achievements.destroy');
        Route::post('skills', [MasterDataController::class, 'storeSkill'])->name('skills.store');
        Route::put('skills/{skill}', [MasterDataController::class, 'updateSkill'])->name('skills.update');
        Route::delete('skills/{skill}', [MasterDataController::class, 'destroySkill'])->name('skills.destroy');
    });
});

require __DIR__ . '/auth.php';
