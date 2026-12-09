<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FieldAssignmentController;
use App\Http\Controllers\FloodDashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SOSController;
use App\Http\Controllers\ZoneController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'landing'])->name('home');
Route::get('/beranda', function () {
    return view('welcome');
})->name('beranda');

// Route Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Aktifkan jika AuthController menangani register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Route Terproteksi Login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::post('/sos/trigger', [SOSController::class, 'trigger'])->name('sos.trigger');

    Route::get('/edukasi', [ArticleController::class, 'index'])->name('edukasi.index');
    Route::get('/edukasi/{article}', [ArticleController::class, 'show'])->name('edukasi.show');

    Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::patch('/', 'update')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
    });

    Route::middleware(['role:admin|superadmin'])->group(function () {
        Route::get('/admin/map', [MapController::class, 'index'])->name('map');

        Route::controller(InventoryController::class)->prefix('inventaris')->name('inventories.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::patch('/items/{item}', 'updateStock')->name('items.update');
            Route::post('/{inventory}/usage', 'storeUsage')->name('usage.store');
            Route::get('/map-points', 'getMapPoints')->name('map-points');
        });

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            Route::patch('/reports/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.updateStatus');
            Route::resource('reports', ReportController::class);

            Route::patch('/sos/{sos}/status', [SOSController::class, 'updateStatus'])->name('sos.updateStatus');
            Route::patch('/parking/{parking}/status', [AdminController::class, 'updateParkingStatus'])->name('parking.updateStatus');

            Route::get('/zones', [ZoneController::class, 'index'])->name('zones.index');
            Route::patch('/zones/{zone}/risk', [ZoneController::class, 'updateRisk'])->name('zones.updateRisk');
            Route::post('/zones', [ZoneController::class, 'store'])->name('zones.store');
            Route::delete('/zones/{zone}', [ZoneController::class, 'destroy'])->name('zones.destroy');

            Route::controller(AssignmentController::class)->prefix('assignments')->name('assignments.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::patch('/{assignment}/complete', 'complete')->name('complete');
                Route::delete('/{assignment}', [AssignmentController::class, 'destroy'])->name('destroy');
            });

            Route::get('/inventories', [InventoryController::class, 'index'])->name('inventories.index');
            Route::post('/inventories', [InventoryController::class, 'store'])->name('inventories.store');

            Route::controller(BroadcastController::class)->prefix('broadcast')->name('broadcast.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('send');
            });

            Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
            Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
            Route::patch('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
            Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

            Route::controller(AdminController::class)->prefix('audit-logs')->name('audit-logs.')->group(function () {
                Route::get('/', 'auditLogs')->name('index');
                Route::post('/', 'storeAuditLog')->name('store');
                Route::patch('/{auditLog}', 'updateAuditLog')->name('update');
                Route::delete('/{auditLog}', 'destroyAuditLog')->name('destroy');
            });
        });

        Route::middleware(['role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
            Route::controller(AdminController::class)->prefix('users')->name('users.')->group(function () {
                Route::get('/', 'users')->name('index');
                Route::post('/', 'storeUser')->name('store');
                Route::patch('/{user}/role', 'updateUserRole')->name('updateRole');
                Route::delete('/{user}', 'destroyUser')->name('destroy');
            });
        });
    });
});

// === Nizam_PBI_02_07_08: Zona & Rute Banjir, Tim Lapangan ===
Route::controller(MapController::class)->group(function () {
    Route::get('/map', 'index')->name('map.index');             // Peta Interaktif + Filter + Titik Kumpul
    Route::get('/map/data', 'data')->name('map.data');          // Endpoint JSON layer spasial OpenLayers
    Route::get('/map/route', 'route')->name('map.route');       // Endpoint Kalkulasi Rute Aman Banjir
});

Route::prefix('zona-banjir')->name('zones.')->controller(ZoneController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::put('/{zone}', 'update')->name('update');
    Route::delete('/{zone}', 'destroy')->name('destroy');
    Route::get('/export/csv', 'exportCsv')->name('export.csv');
});

Route::prefix('tim-lapangan')->name('field-assignments.')->controller(FieldAssignmentController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::put('/{fieldAssignment}', 'update')->name('update');
    Route::patch('/{fieldAssignment}/status', 'updateStatus')->name('update-status');
    Route::delete('/{fieldAssignment}', 'destroy')->name('destroy');
    Route::get('/export/csv', 'exportCsv')->name('export.csv');
});

Route::prefix('monitoring-banjir')->name('flood-dashboard.')->controller(FloodDashboardController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/export/csv', 'exportSummaryCsv')->name('export.csv');
});
