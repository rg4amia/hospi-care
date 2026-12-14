<?php

namespace App\Http\Controllers\Clinic;

use App\Enums\QueueTicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueueTicketResource;
use App\Models\QueueTicket;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QueueController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', QueueTicket::class);

        $ticketQuery = QueueTicket::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($q) use ($search): void {
                    $q->where('reference', 'like', "%{$search}%")
                        ->orWhere('service', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('facility_id'), fn ($query) => $query->where('facility_id', $request->integer('facility_id')));

        $tickets = (clone $ticketQuery)
            ->orderByDesc('arrived_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'waiting' => (clone $ticketQuery)->where('status', QueueTicketStatus::EnAttente->value)->count(),
            'called' => (clone $ticketQuery)->where('status', QueueTicketStatus::Appelle->value)->count(),
            'inProgress' => (clone $ticketQuery)->where('status', QueueTicketStatus::EnCours->value)->count(),
            'averageWait' => number_format((float) (clone $ticketQuery)->avg('waiting_minutes'), 0).' min',
        ];

        return Inertia::render('clinic/queue/index', [
            'tickets' => QueueTicketResource::collection($tickets),
            'stats' => $stats,
            'filters' => $request->only(['search', 'status', 'facility_id']),
        ]);
    }

    public function display(Request $request): Response
    {
        $this->authorize('viewAny', QueueTicket::class);

        return Inertia::render('clinic/queue/display', [
            'tickets' => QueueTicketResource::collection(
                QueueTicket::query()->orderByDesc('arrived_at')->paginate(15)->withQueryString()
            ),
        ]);
    }
}
