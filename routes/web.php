<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\ProfileController; // Default Breeze controller

// 1. Splash Page (The Entry Point)
Route::get('/', function () {
    return view('splash');
})->name('splash');

// 2. Public Resume View
Route::get('/resume', [ResumeController::class, 'index'])->name('resume.public');

Route::get('/resume/pdf', [ResumeController::class, 'downloadPdf'])->name('resume.pdf');

// --- ADMIN ROUTES (Login Required) ---
Route::middleware('auth')->group(function () {
    Route::get('/admin/edit', [ResumeController::class, 'edit'])->name('resume.edit');
    Route::put('/admin/update', [ResumeController::class, 'update'])->name('resume.update');

    // Skills
    Route::post('/admin/skills', [ResumeController::class, 'addSkill'])->name('skill.add');
    Route::delete('/admin/skills/{skill}', [ResumeController::class, 'deleteSkill'])->name('skill.delete');

    // Projects
    Route::post('/admin/projects', [ResumeController::class, 'addProject'])->name('project.add');
    Route::delete('/admin/projects/{project}', [ResumeController::class, 'deleteProject'])->name('project.delete');
    
    // Education
    Route::post('/admin/education', [ResumeController::class, 'addEducation'])->name('education.add');
    Route::delete('/admin/education/{education}', [ResumeController::class, 'deleteEducation'])->name('education.delete');
});

// Auth Routes (Login, etc.)
require __DIR__.'/auth.php';