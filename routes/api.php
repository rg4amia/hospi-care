<?php

use App\Http\Controllers\Api\V1\AdmissionController;
use App\Http\Controllers\Api\V1\AnalyticsController;
use App\Http\Controllers\Api\V1\AppointmentController;
use App\Http\Controllers\Api\V1\ConsultationController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\FacilityController;
use App\Http\Controllers\Api\V1\HomeVisitController;
use App\Http\Controllers\Api\V1\HospitalizationController;
use App\Http\Controllers\Api\V1\InsuranceController;
use App\Http\Controllers\Api\V1\InvoiceController;
use App\Http\Controllers\Api\V1\LaboratoryRequestController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\NursingCareController;
use App\Http\Controllers\Api\V1\PatientCardTokenController;
use App\Http\Controllers\Api\V1\PatientController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\PharmacyController;
use App\Http\Controllers\Api\V1\PrescriptionController;
use App\Http\Controllers\Api\V1\QueueTicketController;
use App\Http\Controllers\Api\V1\TeleconsultationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'status' => 'ok',
    ]))->name('health');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::apiResource('facilities', FacilityController::class)
            ->except(['destroy']);

        Route::apiResource('patients', PatientController::class);
        Route::post('patients/{patient}/merge', [PatientController::class, 'merge'])->name('patients.merge');
        Route::get('patients/{patient}/card', [PatientCardTokenController::class, 'show'])->name('patients.card.show');
        Route::post('patients/{patient}/card', [PatientCardTokenController::class, 'store'])->name('patients.card.store');
        Route::delete('patients/{patient}/card', [PatientCardTokenController::class, 'destroy'])->name('patients.card.destroy');
        Route::apiResource('appointments', AppointmentController::class);
        Route::post('stock-movements', [PharmacyController::class, 'storeStockMovement'])->name('stock-movements.store');
        Route::post('prescriptions/{prescription}/dispense', [PharmacyController::class, 'dispense'])->name('prescriptions.dispense');
        Route::apiResource('queue-tickets', QueueTicketController::class);
        Route::apiResource('admissions', AdmissionController::class);
        Route::apiResource('hospitalizations', HospitalizationController::class);
        Route::apiResource('nursing-cares', NursingCareController::class);
        Route::apiResource('teleconsultations', TeleconsultationController::class);
        Route::apiResource('home-visits', HomeVisitController::class);
        Route::apiResource('insurances', InsuranceController::class);
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::apiResource('consultations', ConsultationController::class);
        Route::apiResource('laboratory-requests', LaboratoryRequestController::class);
        Route::apiResource('prescriptions', PrescriptionController::class);
        Route::apiResource('medications', PharmacyController::class);
        Route::apiResource('invoices', InvoiceController::class);
        Route::apiResource('payments', PaymentController::class);
        Route::apiResource('notifications', NotificationController::class);
    });
});
