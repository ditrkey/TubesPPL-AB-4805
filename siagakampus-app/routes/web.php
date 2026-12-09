<?php

use App\Http\Controllers\FieldAssignmentController;
use App\Http\Controllers\FloodDashboardController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ZoneController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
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
