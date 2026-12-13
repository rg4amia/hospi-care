<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware(['auth'])->prefix('clinic')->group(function () {
    Route::get('/dashboard', fn () => Inertia::render('Clinic/Dashboard'))->name('clinic.dashboard');

    $modules = [
        'patients' => 'patients',
        'patient-card' => 'patient_card',
        'admissions' => 'admissions',
        'appointments' => 'appointments',
        'queue' => 'queue',
        'doctors' => 'doctors',
        'consultations' => 'consultations',
        'medical-records' => 'medical_records',
        'laboratory' => 'laboratory',
        'prescriptions' => 'prescriptions',
        'pharmacy' => 'pharmacy',
        'hospitalization' => 'hospitalization',
        'nursing' => 'nursing',
        'telemedicine' => 'telemedicine',
        'home-visits' => 'home_visits',
        'patient-portal' => 'patient_portal',
        'billing' => 'billing',
        'insurance' => 'insurance',
        'analytics' => 'analytics',
        'administration' => 'administration',
        'notifications' => 'notifications',
    ];

    foreach ($modules as $uri => $page) {
        Route::get("/{$uri}", fn () => Inertia::render("Clinic/{$page}"))
            ->name("clinic.{$page}");
    }
});
