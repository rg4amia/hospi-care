<?php

namespace App\Providers;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\QueueTicket;
use App\Policies\AdmissionPolicy;
use App\Policies\AppointmentPolicy;
use App\Policies\ConsultationPolicy;
use App\Policies\FacilityPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\NotificationPolicy;
use App\Policies\PatientPolicy;
use App\Policies\PaymentPolicy;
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
        Notification::class => NotificationPolicy::class,
        Patient::class => PatientPolicy::class,
        Payment::class => PaymentPolicy::class,
        QueueTicket::class => QueueTicketPolicy::class,
    ];
}
