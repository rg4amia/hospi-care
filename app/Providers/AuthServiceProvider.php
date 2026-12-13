<?php

namespace App\Providers;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\QueueTicket;
use App\Policies\AdmissionPolicy;
use App\Policies\AppointmentPolicy;
use App\Policies\ConsultationPolicy;
use App\Policies\FacilityPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\PatientPolicy;
use App\Policies\QueueTicketPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Admission::class => AdmissionPolicy::class,
        Appointment::class => AppointmentPolicy::class,
        Consultation::class => ConsultationPolicy::class,
        Facility::class => FacilityPolicy::class,
        Invoice::class => InvoicePolicy::class,
        Patient::class => PatientPolicy::class,
        QueueTicket::class => QueueTicketPolicy::class,
    ];
}
