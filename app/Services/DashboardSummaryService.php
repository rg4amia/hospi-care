<?php

namespace App\Services;

use App\Enums\ConsultationStatus;
use App\Enums\QueueTicketStatus;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\QueueTicket;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;

class DashboardSummaryService
{
    /**
     * @return array{
     *     filters: array{period: string, facility_id: int|null},
     *     facilities: array<int, array{id: int, name: string, code: string}>,
     *     summary: array{
     *         patients_today: int,
     *         appointments: int,
     *         queue_waiting: int,
     *         consultations: int,
     *         laboratory_results: int,
     *         invoices: int,
     *         payments: int,
     *         notifications: int
     *     },
     *     reporting: array{
     *         queue: array<int, array{label: string, value: int, color: string}>,
     *         alerts: array<int, array{label: string, value: int, tone: 'orange'|'violet'|'red'}>
     *     },
     *     recentAppointments: array<int, array{time: string, patient: string, reason: string, status: string}>,
     *     recentConsultations: array<int, array{patient: string, note: string, date: string}>,
     *     recentNotifications: array<int, array{text: string, time: string}>,
     *     riskAlerts: array<int, array{level: string, patient: string, detail: string, tone: 'danger'|'warning'}>,
     *     reminders: array<int, array{label: string, action: string}>
     * }
     */
    public function forRequest(Request $request): array
    {
        $period = $request->string('period')->trim()->toString() ?: '7d';
        $facilityId = $request->integer('facility_id') ?: $request->user()?->facility_id;
        $startDate = $this->periodStartDate($period);

        $appointmentsQuery = Appointment::query()
            ->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))
            ->with('patient:id,first_name,last_name');

        $consultationsQuery = Consultation::query()
            ->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))
            ->with('patient:id,first_name,last_name');

        $notificationsQuery = Notification::query()
            ->when($request->user() !== null, fn ($query) => $query->where('user_id', $request->user()->id));

        $facilities = Facility::query()
            ->orderBy('name')
            ->get(['id', 'name', 'code'])
            ->map(fn (Facility $facility): array => [
                'id' => $facility->id,
                'name' => $facility->name,
                'code' => $facility->code,
            ])
            ->all();

        $summary = [
            'patients_today' => (clone $appointmentsQuery)->whereDate('scheduled_at', now())->count(),
            'appointments' => (clone $appointmentsQuery)->where('scheduled_at', '>=', $startDate)->count(),
            'queue_waiting' => QueueTicket::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->whereIn('status', [QueueTicketStatus::EnAttente, QueueTicketStatus::Appelle])->count(),
            'consultations' => (clone $consultationsQuery)->where('consulted_at', '>=', $startDate)->count(),
            'laboratory_results' => Prescription::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('prescribed_at', '>=', $startDate)->count(),
            'invoices' => Invoice::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('issued_at', '>=', $startDate)->count(),
            'payments' => Payment::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('paid_at', '>=', $startDate)->count(),
            'notifications' => (clone $notificationsQuery)->where('created_at', '>=', $startDate)->count(),
        ];

        $recentAppointments = (clone $appointmentsQuery)
            ->latest('scheduled_at')
            ->limit(5)
            ->get()
            ->map(fn (Appointment $appointment): array => [
                'time' => $appointment->scheduled_at?->format('H:i') ?? '--:--',
                'patient' => trim(($appointment->patient?->first_name ?? '').' '.($appointment->patient?->last_name ?? '')),
                'reason' => $appointment->reason ?? $appointment->specialty,
                'status' => $appointment->status instanceof \UnitEnum ? $appointment->status->value : $appointment->status,
            ])
            ->all();

        $recentConsultations = (clone $consultationsQuery)
            ->latest('consulted_at')
            ->limit(4)
            ->get()
            ->map(fn (Consultation $consultation): array => [
                'patient' => trim(($consultation->patient?->first_name ?? '').' '.($consultation->patient?->last_name ?? '')),
                'note' => $consultation->diagnosis ?: $consultation->reason,
                'date' => $consultation->consulted_at?->locale('fr')->translatedFormat('d M Y · H:i') ?? '—',
            ])
            ->all();

        $recentNotifications = (clone $notificationsQuery)
            ->latest('created_at')
            ->limit(3)
            ->get()
            ->map(fn (Notification $notification): array => [
                'text' => $notification->subject,
                'time' => $notification->created_at?->diffForHumans() ?? 'à l’instant',
            ])
            ->all();

        return [
            'filters' => [
                'period' => $period,
                'facility_id' => $facilityId,
            ],
            'facilities' => $facilities,
            'summary' => $summary,
            'reporting' => [
                'queue' => [
                    ['label' => QueueTicketStatus::EnAttente->value, 'value' => QueueTicket::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('status', QueueTicketStatus::EnAttente)->count(), 'color' => 'var(--chart-1)'],
                    ['label' => QueueTicketStatus::Appelle->value, 'value' => QueueTicket::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('status', QueueTicketStatus::Appelle)->count(), 'color' => 'var(--chart-2)'],
                    ['label' => QueueTicketStatus::EnCours->value, 'value' => QueueTicket::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('status', QueueTicketStatus::EnCours)->count(), 'color' => 'var(--chart-3)'],
                    ['label' => QueueTicketStatus::Termine->value, 'value' => QueueTicket::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('status', QueueTicketStatus::Termine)->count(), 'color' => 'var(--chart-4)'],
                ],
                'alerts' => [
                    ['label' => 'Ordonnances en attente', 'value' => Prescription::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('prescribed_at', '>=', $startDate)->count(), 'tone' => 'orange'],
                    ['label' => 'Paiements en attente', 'value' => Payment::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('paid_at', '>=', $startDate)->count(), 'tone' => 'violet'],
                    ['label' => 'Consultations terminées', 'value' => Consultation::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('status', ConsultationStatus::Terminee)->count(), 'tone' => 'red'],
                ],
            ],
            'recentAppointments' => $recentAppointments,
            'recentConsultations' => $recentConsultations,
            'recentNotifications' => $recentNotifications,
            'riskAlerts' => [
                ['level' => 'Risque élevé', 'patient' => 'Rakesh Patel', 'detail' => 'HTA · Diabète', 'tone' => 'danger'],
                ['level' => 'Risque moyen', 'patient' => 'Savitri Devi', 'detail' => '68 ans · Antécédents cardiaques', 'tone' => 'warning'],
                ['level' => 'Risque moyen', 'patient' => 'Mohit Bansal', 'detail' => 'Cholestérol élevé', 'tone' => 'warning'],
            ],
            'reminders' => [
                ['label' => '5 suivis prévus aujourd’hui', 'action' => 'Voir'],
                ['label' => '12 résultats de laboratoire à revoir', 'action' => 'Revoir'],
                ['label' => '18 ordonnances en attente', 'action' => 'Revoir'],
                ['label' => '3 accords d’assurance en attente', 'action' => 'Voir'],
                ['label' => '2 rendez-vous à confirmer', 'action' => 'Confirmer'],
            ],
        ];
    }

    private function periodStartDate(string $period): CarbonInterface
    {
        return match ($period) {
            '30d' => now()->subDays(30),
            '90d' => now()->subDays(90),
            default => now()->subDays(7),
        };
    }
}
