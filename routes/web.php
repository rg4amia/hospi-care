<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::inertia('clinical', 'clinical')->name('clinical.index');

    Route::prefix('clinic')->name('clinic.')->group(function () {
        $modules = [
            'patients', 'patient-card', 'appointments', 'queue',
            'consultations', 'laboratory', 'prescriptions', 'pharmacy', 'hospitalization',
            'telemedicine', 'home-visits', 'billing', 'patient-portal',
            'analytics', 'administration', 'notifications',
        ];

        foreach ($modules as $module) {
            Route::inertia($module, 'clinic/module', ['module' => $module])->name($module);
        }
    });
});

require __DIR__.'/settings.php';
