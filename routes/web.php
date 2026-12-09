<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SosController;
use App\Http\Controllers\ZoneController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Fitur Warga Tel-U
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::post('/sos/trigger', [SosController::class, 'trigger'])->name('sos.trigger');
    Route::get('/edukasi', [ArticleController::class, 'index'])->name('edukasi.index');

    // Area Operasional Admin & Superadmin
    Route::middleware(['role:admin|superadmin'])->prefix('admin')->name('admin.')->group(function () {
        // PBI-05: Verifikasi Laporan Banjir (CRUD Lengkap)
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports', [ReportController::class, 'adminStore'])->name('reports.store');
        Route::patch('/reports/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.updateStatus');
        Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');

        // PBI-06 & PBI-09: SOS & Kontrol Parkir
        Route::patch('/sos/{sos}/status', [SosController::class, 'updateStatus'])->name('sos.updateStatus');
        Route::patch('/parking/{parking}/status', [AdminController::class, 'updateParkingStatus'])->name('parking.updateStatus');

        // PBI-11: Broadcast Early Warning
        Route::post('/broadcast', [AdminController::class, 'sendBroadcast'])->name('broadcast.send');

        // PBI-02: Zona Rawan Banjir
        Route::get('/zones', [ZoneController::class, 'index'])->name('zones.index');
        Route::patch('/zones/{zone}/risk', [ZoneController::class, 'updateRisk'])->name('zones.updateRisk');

        // PBI-07: Penugasan Tim Lapangan
        Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
        Route::post('/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::patch('/assignments/{assignment}/complete', [AssignmentController::class, 'complete'])->name('assignments.complete');

        // PBI-12: Inventaris Alat Bencana
        Route::get('/inventories', [InventoryController::class, 'index'])->name('inventories.index');
        Route::post('/inventories', [InventoryController::class, 'store'])->name('inventories.store');

        // PBI-13: Tambah Materi Edukasi & SOP
        Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');

        // PBI-10: System Audit Trail (CRUD Lengkap)
        Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit-logs.index');
        Route::post('/audit-logs', [AdminController::class, 'storeAuditLog'])->name('audit-logs.store');
        Route::patch('/audit-logs/{auditLog}', [AdminController::class, 'updateAuditLog'])->name('audit-logs.update');
        Route::delete('/audit-logs/{auditLog}', [AdminController::class, 'destroyAuditLog'])->name('audit-logs.destroy');
    });

    // Area Khusus Superadmin — PBI-03: Manajemen Role RBAC (CRUD Lengkap)
    Route::middleware(['role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.updateRole');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });

    // Profile Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';