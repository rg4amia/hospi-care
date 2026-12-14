<?php

use App\Http\Controllers\Clinic\AppointmentsController;
use App\Http\Controllers\Clinic\ConsultationsController;
use App\Http\Controllers\Clinic\PatientsController;
use App\Http\Controllers\Clinic\QueueController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::inertia('clinical', 'clinical')->name('clinical.index');

    Route::prefix('clinic')->name('clinic.')->group(function () {
        Route::get('patients', [PatientsController::class, 'index'])->name('patients');
        Route::get('patients/create', [PatientsController::class, 'create'])->name('patients.create');
        Route::post('patients', [PatientsController::class, 'store'])->name('patients.store');
        Route::get('patients/{patient}', [PatientsController::class, 'show'])->name('patients.show');
        Route::get('patients/{patient}/edit', [PatientsController::class, 'edit'])->name('patients.edit');
        Route::match(['put', 'patch'], 'patients/{patient}', [PatientsController::class, 'update'])->name('patients.update');
        Route::delete('patients/{patient}', [PatientsController::class, 'destroy'])->name('patients.destroy');

        Route::get('appointments', [AppointmentsController::class, 'index'])->name('appointments');
        Route::get('appointments/create', [AppointmentsController::class, 'create'])->name('appointments.create');
        Route::post('appointments', [AppointmentsController::class, 'store'])->name('appointments.store');
        Route::get('appointments/{appointment}', [AppointmentsController::class, 'show'])->name('appointments.show');
        Route::get('appointments/{appointment}/edit', [AppointmentsController::class, 'edit'])->name('appointments.edit');
        Route::match(['put', 'patch'], 'appointments/{appointment}', [AppointmentsController::class, 'update'])->name('appointments.update');
        Route::delete('appointments/{appointment}', [AppointmentsController::class, 'destroy'])->name('appointments.destroy');

        Route::get('queue', [QueueController::class, 'index'])->name('queue');
        Route::get('queue/display', [QueueController::class, 'display'])->name('queue.display');

        Route::get('consultations', [ConsultationsController::class, 'index'])->name('consultations');
        Route::get('consultations/create', [ConsultationsController::class, 'create'])->name('consultations.create');
        Route::post('consultations', [ConsultationsController::class, 'store'])->name('consultations.store');
        Route::get('consultations/{consultation}', [ConsultationsController::class, 'show'])->name('consultations.show');
        Route::get('consultations/{consultation}/edit', [ConsultationsController::class, 'edit'])->name('consultations.edit');
        Route::match(['put', 'patch'], 'consultations/{consultation}', [ConsultationsController::class, 'update'])->name('consultations.update');
        Route::delete('consultations/{consultation}', [ConsultationsController::class, 'destroy'])->name('consultations.destroy');
    });
});

require __DIR__.'/settings.php';
