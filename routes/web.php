<?php

use App\Http\Controllers\Clinic\AdministrationController;
use App\Http\Controllers\Clinic\AdmissionsController;
use App\Http\Controllers\Clinic\AppointmentsController;
use App\Http\Controllers\Clinic\ConsultationsController;
use App\Http\Controllers\Clinic\GlobalSearchController;
use App\Http\Controllers\Clinic\HomeVisitsController;
use App\Http\Controllers\Clinic\HospitalizationsController;
use App\Http\Controllers\Clinic\InsurancesController;
use App\Http\Controllers\Clinic\InvoicesController;
use App\Http\Controllers\Clinic\LaboratoryRequestsController;
use App\Http\Controllers\Clinic\NotificationsController;
use App\Http\Controllers\Clinic\NursingCaresController;
use App\Http\Controllers\Clinic\PatientsController;
use App\Http\Controllers\Clinic\PaymentsController;
use App\Http\Controllers\Clinic\PharmacyController;
use App\Http\Controllers\Clinic\PrescriptionsController;
use App\Http\Controllers\Clinic\QueueController;
use App\Http\Controllers\Clinic\TeleconsultationsController;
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

        Route::get('administration', AdministrationController::class)->name('administration');
        Route::put('administration/{facility}', [AdministrationController::class, 'update'])->name('administration.update');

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

        Route::get('admissions', [AdmissionsController::class, 'index'])->name('admissions');
        Route::get('laboratory-requests', [LaboratoryRequestsController::class, 'index'])->name('laboratory-requests');
        Route::get('prescriptions', [PrescriptionsController::class, 'index'])->name('prescriptions');
        Route::get('prescriptions/{prescription}', [PrescriptionsController::class, 'show'])->name('prescriptions.show');
        Route::get('prescriptions/{prescription}/pdf', [PrescriptionsController::class, 'pdf'])->name('prescriptions.pdf');
        Route::get('pharmacy', [PharmacyController::class, 'index'])->name('pharmacy');
        Route::get('notifications', [NotificationsController::class, 'index'])->name('notifications');
        Route::get('home-visits', [HomeVisitsController::class, 'index'])->name('home-visits');
        Route::get('hospitalizations', [HospitalizationsController::class, 'index'])->name('hospitalizations');
        Route::get('insurances', [InsurancesController::class, 'index'])->name('insurances');
        Route::get('invoices', [InvoicesController::class, 'index'])->name('invoices');
        Route::get('payments', [PaymentsController::class, 'index'])->name('payments');
        Route::get('search', [GlobalSearchController::class, 'index'])->name('search');
        Route::get('teleconsultations', [TeleconsultationsController::class, 'index'])->name('teleconsultations');
        Route::get('nursing-cares', [NursingCaresController::class, 'index'])->name('nursing-cares');
    });
});

require __DIR__.'/settings.php';
