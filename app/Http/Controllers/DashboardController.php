<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\QueueTicket;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $period = $request->string('period')->trim()->toString() ?: '7d';
        $facilityId = $request->integer('facility_id') ?: null;
        $startDate = $this->periodStartDate($period);

        $facilities = Facility::query()
            ->orderBy('name')
            ->get(['id', 'name', 'code'])
            ->map(fn (Facility $facility): array => [
                'id' => $facility->id,
                'name' => $facility->name,
                'code' => $facility->code,
            ]);

        $summary = [
            'patients_today' => Appointment::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->whereDate('scheduled_at', now())->count(),
            'appointments' => Appointment::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('scheduled_at', '>=', $startDate)->count(),
            'queue_waiting' => QueueTicket::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->whereIn('status', ['En attente', 'Appelé'])->count(),
            'consultations' => Appointment::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('scheduled_at', '>=', $startDate)->where('status', 'Terminée')->count(),
            'laboratory_results' => Prescription::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('prescribed_at', '>=', $startDate)->count(),
            'invoices' => Invoice::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('issued_at', '>=', $startDate)->count(),
            'payments' => Payment::query()->when($facilityId, fn ($query) => $query->where('facility_id', $facilityId))->where('paid_at', '>=', $startDate)->count(),
            'notifications' => Notification::query()->when($facilityId, fn ($query) => $query->where('user_id', $request->user()?->id))->where('created_at', '>=', $startDate)->count(),
        ];

        return Inertia::render('dashboard', [
            'filters' => [
                'period' => $period,
                'facility_id' => $facilityId,
            ],
            'facilities' => $facilities,
            'summary' => $summary,
            'reporting' => [
                'queue' => [
                    ['label' => 'En attente', 'value' => 14, 'color' => 'var(--chart-1)'],
                    ['label' => 'En consultation', 'value' => 16, 'color' => 'var(--chart-2)'],
                    ['label' => 'Terminés', 'value' => 10, 'color' => 'var(--chart-3)'],
                    ['label' => 'Absents', 'value' => 2, 'color' => 'var(--chart-4)'],
                ],
                'alerts' => [
                    ['label' => 'Ordonnances en attente', 'value' => 18, 'tone' => 'orange'],
                    ['label' => 'Résultats à valider', 'value' => 12, 'tone' => 'violet'],
                    ['label' => 'Paiements en attente', 'value' => 3, 'tone' => 'red'],
                ],
            ],
        ]);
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
