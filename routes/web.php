<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TimesheetController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Timesheets
    Route::resource('timesheets', TimesheetController::class);
    Route::post('timesheets/{timesheet}/approve', [TimesheetController::class, 'approve'])
        ->name('timesheets.approve')
        ->middleware('role.mc');
    Route::post('timesheets/bulk-approve', [TimesheetController::class, 'bulkApprove'])
        ->name('timesheets.bulk-approve')
        ->middleware('role.mc');
    
    // Vehicles - LM and MC only
    Route::resource('vehicles', VehicleController::class)
        ->middleware('role.lm');
    
    // Projects - LM and MC only
    Route::resource('projects', ProjectController::class)
        ->middleware('role.lm');
    
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('vehicle-utilization', [ReportController::class, 'vehicleUtilization'])->name('vehicle-utilization');
        Route::get('project-summary', [ReportController::class, 'projectSummary'])->name('project-summary');
        Route::get('export/pdf/{type}', [ReportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('export/excel/{type}', [ReportController::class, 'exportExcel'])->name('export.excel');
    })->middleware('role.lm');
});
