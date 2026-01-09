<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TimesheetController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SupplierController;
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
    
    // Vehicles - LM has full CRUD, DC can only create
    Route::resource('vehicles', VehicleController::class);

    // Projects - LM and MC only
    Route::resource('projects', ProjectController::class)
        ->middleware('role.lm');

    // Suppliers - LM has full CRUD, DC can only create
    Route::resource('suppliers', SupplierController::class);

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('vehicle-utilization', [ReportController::class, 'vehicleUtilization'])->name('vehicle-utilization');
        Route::get('project-summary', [ReportController::class, 'projectSummary'])->name('project-summary');
        Route::get('my-timesheets', [ReportController::class, 'myTimesheets'])->name('my-timesheets');
        Route::get('export/pdf/{type}', [ReportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('export/excel/{type}', [ReportController::class, 'exportExcel'])->name('export.excel');
    })->middleware('role.lm');

    // DC Reports - for viewing their own timesheet reports
    Route::get('my-reports', [ReportController::class, 'dcReports'])
        ->name('dc.reports')
        ->middleware('role.dc');
});
