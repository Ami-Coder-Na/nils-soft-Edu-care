<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CircularController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\StudentAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/pad-87', fn () => response()->file(base_path('pad-87 (2).html')))->name('pad87');
Route::get('/guideline/bcs-preparation', [LandingController::class, 'bcsGuide'])->name('guideline.bcs');

// Standalone Tools
Route::view('/tools/cv-builder', 'tools.cv-builder')->name('tools.cv');
Route::view('/tools/image-resizer', 'tools.image-resizer')->name('tools.resizer');
Route::view('/tools/age-calculator', 'tools.age-calculator')->name('tools.age');

// Student Auth & Dashboard
Route::get('/login', [StudentAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [StudentAuthController::class, 'login'])->name('login.submit');
Route::get('/register', [StudentAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [StudentAuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');
Route::get('/student/dashboard', [StudentAuthController::class, 'dashboard'])
    ->middleware('auth')
    ->name('student.dashboard');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware(['admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        // Circulars
        Route::get('/circulars', [CircularController::class, 'index'])->name('circulars.index');
        Route::get('/circulars/create', [CircularController::class, 'create'])->name('circulars.create');
        Route::get('/circulars/{circular}', [CircularController::class, 'show'])->name('circulars.show');
        Route::post('/circulars', [CircularController::class, 'store'])->name('circulars.store');
        Route::put('/circulars/{circular}', [CircularController::class, 'update'])->name('circulars.update');
        Route::patch('/circulars/{circular}/toggle', [CircularController::class, 'toggle'])->name('circulars.toggle');
        Route::delete('/circulars/{circular}', [CircularController::class, 'destroy'])->name('circulars.destroy');

        // Questions
        Route::get('/questions', [QuestionController::class, 'index'])->name('questions.index');
        Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');
        Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
        Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
        Route::get('/questions/export', [QuestionController::class, 'export'])->name('questions.export');

        // Orders
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

        // Reports & Feedback
        Route::get('/reports', [ReportController::class, 'reports'])->name('reports.index');
        Route::patch('/reports/{report}', [ReportController::class, 'resolveReport'])->name('reports.resolve');
        Route::get('/feedback', [ReportController::class, 'feedback'])->name('feedback.index');

        // Users
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');

        // Settings, Catalog, Layout, Push
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/catalog', [SettingController::class, 'catalog'])->name('catalog.index');
        Route::get('/layout', [SettingController::class, 'layout'])->name('layout.index');
        Route::get('/push', [SettingController::class, 'push'])->name('push.index');
        Route::post('/push', [SettingController::class, 'sendPush'])->name('push.send');

        // Unified CRUD Modules (slides, videos, circulars, notes, sets, courses, stories, books, notices, mentors, plans, exams)
        Route::get('/m/{module}', [ModuleController::class, 'index'])
            ->where('module', 'slides|videos|circulars|notes|sets|courses|stories|books|notices|mentors|plans|exams')
            ->name('module.index');
        Route::post('/m/{module}', [ModuleController::class, 'store'])
            ->where('module', 'slides|videos|circulars|notes|sets|courses|stories|books|notices|mentors|plans|exams')
            ->name('module.store');
        Route::delete('/m/{module}/{id}', [ModuleController::class, 'destroy'])
            ->where('module', 'slides|videos|circulars|notes|sets|courses|stories|books|notices|mentors|plans|exams')
            ->name('module.destroy');
    });
});
