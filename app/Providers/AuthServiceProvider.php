<?php

namespace App\Providers;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\HomeVisit;
use App\Models\Hospitalization;
use App\Models\Insurance;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\QueueTicket;
use App\Models\Teleconsultation;
use App\Models\User;
use App\Policies\AdmissionPolicy;
use App\Policies\AnalyticsPolicy;
use App\Policies\AppointmentPolicy;
use App\Policies\ConsultationPolicy;
use App\Policies\FacilityPolicy;
use App\Policies\HomeVisitPolicy;
use App\Policies\HospitalizationPolicy;
use App\Policies\InsurancePolicy;
use App\Policies\InvoicePolicy;
use App\Policies\NotificationPolicy;
use App\Policies\PatientPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\QueueTicketPolicy;
use App\Policies\TeleconsultationPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Admission::class => AdmissionPolicy::class,
        Appointment::class => AppointmentPolicy::class,
        Consultation::class => ConsultationPolicy::class,
        Facility::class => FacilityPolicy::class,
        Hospitalization::class => HospitalizationPolicy::class,
        HomeVisit::class => HomeVisitPolicy::class,
        Insurance::class => InsurancePolicy::class,
        Invoice::class => InvoicePolicy::class,
        Notification::class => NotificationPolicy::class,
        Patient::class => PatientPolicy::class,
        Payment::class => PaymentPolicy::class,
        QueueTicket::class => QueueTicketPolicy::class,
        Teleconsultation::class => TeleconsultationPolicy::class,
        User::class => AnalyticsPolicy::class,
    ];
}
