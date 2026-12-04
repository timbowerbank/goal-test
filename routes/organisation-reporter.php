<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganisationReporter\DashboardController;
use App\Http\Controllers\OrganisationReporter\RegionController;
use App\Http\Controllers\OrganisationReporter\HomeController;
use App\Http\Controllers\OrganisationReporter\ManagerController;
use App\Http\Controllers\OrganisationReporter\ClientController;
use App\Http\Controllers\OrganisationReporter\CarerController;



Route::middleware(['auth', 'organisation-reporter.org.access'])
    ->prefix('organisations/{org_id}/organisation-reporter')
    ->name('organisation-reporter.')->group(function(){

        Route::get('inactive', function(){
            return view('organisation-reporter.inactive');
        })->name('inactive');

        Route::get('pending-verification', function () {
            return view('organisation-reporter.pending-verification');
        })->name('pending-verification');

        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('regions/{region_id}', [RegionController::class, 'show'])->name('view-region');

        Route::get('homes', [HomeController::class, 'index'])->name('view-all-homes');

        Route::get('homes/{home_id}', [HomeController::class, 'show'])->name('view-home');

        Route::get('managers', [ManagerController::class, 'index'])->name('view-managers');
        Route::get('managers/{manager_id}', [ManagerController::class, 'show'])->name('view-manager');

        Route::get('clients', [ClientController::class, 'index'])->name('view-clients');
        Route::get('clients/{client_id}', [ClientController::class, 'show'])->name('view-client');

        Route::get('carers', [CarerController::class, 'index'])->name('view-carers');

});