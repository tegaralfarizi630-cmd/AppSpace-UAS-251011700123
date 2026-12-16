<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\PublicApplicationController;
use App\Models\Application;
use App\Models\User;

// AUTHENTICATION

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// HALAMAN PUBLIK

Route::get('/', [PublicApplicationController::class, 'index'])
    ->name('home');

Route::get('/applications/{application}', [PublicApplicationController::class, 'show'])
    ->name('public.applications.show');

// HALAMAN ADMINISTRATOR

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', function () {

            $totalApplications = Application::count();
            $totalUsers = User::count();
            $totalAdmins = User::where('is_admin', true)->count();

            return view('admin.dashboard', compact(
                'totalApplications',
                'totalUsers',
                'totalAdmins'
            ));

        })->name('dashboard');

        Route::resource('applications', ApplicationController::class)
            ->except(['show']);

        Route::get('/reports/applications', [ReportController::class, 'applications'])
            ->name('reports.applications');
    });
