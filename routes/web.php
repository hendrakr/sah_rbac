<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\MetadataController;
use App\Http\Controllers\Admin\BeritaController;

// =====================================
// AUTH
// =====================================
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

// =====================================
// FRONTEND
// =====================================
Route::get('/', fn() => view('frontend.home'))->name('home');
Route::get('/about', fn() => view('frontend.about'))->name('about');

// =====================================
// BACKEND
// =====================================
Route::middleware(['auth', 'backend'])
    ->prefix('backend')
    ->name('backend.')
    ->group(function () {

        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        Route::get('dashboard', fn() => view('backend.dashboard.index'))->name('dashboard');

        // ============================
        // ADMIN - RBAC
        // ============================
        Route::middleware(['role:admin'])->group(function () {

            Route::get('users/datatable', [UserController::class, 'datatable'])->name('users.datatable');
            Route::resource('users', UserController::class)->except(['create', 'edit']);

            Route::get('roles/datatable', [RoleController::class, 'datatable'])->name('roles.datatable');
            Route::resource('roles', RoleController::class)->except(['create', 'edit']);

            Route::get('permissions/datatable', [PermissionController::class, 'datatable'])->name('permissions.datatable');
            Route::resource('permissions', PermissionController::class)->except(['create', 'edit']);
       
            Route::get('permissions/datatable', [PermissionController::class, 'datatable'])->name('permissions.datatable');
            Route::resource('permissions', PermissionController::class)->except(['create', 'edit']);
            
            Route::get('kategori_berita/datatable', [\App\Http\Controllers\Admin\KategoriBeritaController::class, 'datatable'])->name('kategori_berita.datatable');
            Route::resource('kategori_berita', \App\Http\Controllers\Admin\KategoriBeritaController::class)->except(['create','edit']);

            Route::get('berita/datatable', [\App\Http\Controllers\Admin\BeritaController::class, 'datatable'])->name('berita.datatable');
            Route::resource('berita', \App\Http\Controllers\Admin\BeritaController::class)->except(['create','edit']);

            Route::get('jdih/datatable', [\App\Http\Controllers\Admin\JdihController::class, 'datatable'])
        ->name('jdih.datatable');
            Route::resource('jdih', \App\Http\Controllers\Admin\JdihController::class)
        ->except(['create','edit']);

        });

      

        // ============================
        // CRUD DATA & METADATA
        // ============================
        Route::middleware('permission:data.view')->group(function () {
            Route::resource('data', DataController::class);
        });

        Route::middleware('permission:metadata.view')->group(function () {
            Route::resource('metadata', MetadataController::class);
        });

        // ============================
        // VERIFIKASI
        // ============================
        Route::middleware(['permission:data.verify'])->group(function () {
            Route::get('verify', fn() => 'Verifikasi')->name('verify.index');
        });

        // ============================
        // VALIDASI
        // ============================
        Route::middleware(['permission:data.validate'])->group(function () {
            Route::get('validate', fn() => 'Validasi')->name('validate.index');
        });

        // ============================
        // MONITORING
        // ============================
        Route::middleware(['permission:data.monitor'])->group(function () {
            Route::get('monitoring', [\App\Http\Controllers\MonitoringController::class, 'index'])
                ->name('monitoring.index');
        });

    });

