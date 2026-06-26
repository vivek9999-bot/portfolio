<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/',           [PortfolioController::class, 'home'])->name('home');
Route::get('/about',      [PortfolioController::class, 'about'])->name('about');
Route::get('/skills',     [PortfolioController::class, 'skills'])->name('skills');
Route::get('/projects',   [PortfolioController::class, 'projects'])->name('projects');
Route::get('/services',   [PortfolioController::class, 'services'])->name('services');
Route::get('/experience', [PortfolioController::class, 'experience'])->name('experience');
Route::get('/contact',    [PortfolioController::class, 'contact'])->name('contact');
Route::post('/contact',   [ContactController::class,   'store'])->name('contact.store');


use Illuminate\Support\Facades\Mail;

Route::get('/smtp-test', function () {
    try {
        Mail::raw('SMTP Test Email', function ($message) {
            $message->to('vivekkantiwal99@gmail.com')
                    ->subject('SMTP Test');
        });

        return 'MAIL SENT';
    } catch (\Exception $e) {
        return $e->getMessage();
    }
});





/* =====================================================
   FILE: routes/web.php
   In yeh saari lines apni existing routes/web.php mein
   ADD karo (neeche ya jahan bhi convenient lage).
   Top par yeh use statement add karna mat bhoolna:
   ===================================================== */

use App\Http\Controllers\AdminController;

/* ─────────────────────────────────────────
   ADMIN ROUTES
   ───────────────────────────────────────── */

// Login (no auth needed)
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Protected admin routes
Route::middleware('admin.auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Projects
    Route::get('/projects', [AdminController::class, 'projectsIndex'])->name('projects');
    Route::get('/projects/create', [AdminController::class, 'projectsCreate'])->name('projects.create');
    Route::post('/projects', [AdminController::class, 'projectsStore'])->name('projects.store');
    Route::get('/projects/{project}/edit', [AdminController::class, 'projectsEdit'])->name('projects.edit');
    Route::put('/projects/{project}', [AdminController::class, 'projectsUpdate'])->name('projects.update');
    Route::delete('/projects/{project}', [AdminController::class, 'projectsDestroy'])->name('projects.destroy');

    // Skills
    Route::get('/skills', [AdminController::class, 'skillsIndex'])->name('skills');
    Route::get('/skills/create', [AdminController::class, 'skillsCreate'])->name('skills.create');
    Route::post('/skills', [AdminController::class, 'skillsStore'])->name('skills.store');
    Route::get('/skills/{skill}/edit', [AdminController::class, 'skillsEdit'])->name('skills.edit');
    Route::put('/skills/{skill}', [AdminController::class, 'skillsUpdate'])->name('skills.update');
    Route::delete('/skills/{skill}', [AdminController::class, 'skillsDestroy'])->name('skills.destroy');

    // Services
    Route::get('/services', [AdminController::class, 'servicesIndex'])->name('services');
    Route::get('/services/create', [AdminController::class, 'servicesCreate'])->name('services.create');
    Route::post('/services', [AdminController::class, 'servicesStore'])->name('services.store');
    Route::get('/services/{service}/edit', [AdminController::class, 'servicesEdit'])->name('services.edit');
    Route::put('/services/{service}', [AdminController::class, 'servicesUpdate'])->name('services.update');
    Route::delete('/services/{service}', [AdminController::class, 'servicesDestroy'])->name('services.destroy');

    // Experience
    Route::get('/experience', [AdminController::class, 'experienceIndex'])->name('experience');
    Route::get('/experience/create', [AdminController::class, 'experienceCreate'])->name('experience.create');
    Route::post('/experience', [AdminController::class, 'experienceStore'])->name('experience.store');
    Route::get('/experience/{experience}/edit', [AdminController::class, 'experienceEdit'])->name('experience.edit');
    Route::put('/experience/{experience}', [AdminController::class, 'experienceUpdate'])->name('experience.update');
    Route::delete('/experience/{experience}', [AdminController::class, 'experienceDestroy'])->name('experience.destroy');

    // Messages
    Route::get('/messages', [AdminController::class, 'messagesIndex'])->name('messages');
    Route::post('/messages/{message}/read', [AdminController::class, 'messageRead'])->name('messages.read');
    Route::post('/messages/read-all', [AdminController::class, 'messagesReadAll'])->name('messages.readAll');
    Route::delete('/messages/{message}', [AdminController::class, 'messagesDestroy'])->name('messages.destroy');

    // Settings
    Route::get('/settings', [AdminController::class, 'settingsIndex'])->name('settings');
    Route::put('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');

});
