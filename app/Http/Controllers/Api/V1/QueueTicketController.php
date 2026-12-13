<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreQueueTicketRequest;
use App\Http\Requests\Api\V1\UpdateQueueTicketRequest;
use App\Http\Resources\QueueTicketResource;
use App\Models\QueueTicket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class QueueTicketController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = QueueTicket::query();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('service', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return QueueTicketResource::collection(
            $query->orderByDesc('arrived_at')->paginate(15)->withQueryString()
        );
    }

    public function store(StoreQueueTicketRequest $request): JsonResponse
    {
        $ticket = DB::transaction(fn () => QueueTicket::create($request->validated()));

        return response()->json(['data' => new QueueTicketResource($ticket)], 201);
    }

    public function show(Request $request, QueueTicket $queueTicket): QueueTicketResource
    {
        if ($request->user() !== null && $request->user()->facility_id !== $queueTicket->facility_id && ! $request->user()->hasRole('administrateur')) {
            abort(404);
        }

        $this->authorize('view', $queueTicket);

        return new QueueTicketResource($queueTicket);
    }

    public function update(UpdateQueueTicketRequest $request, QueueTicket $queueTicket): QueueTicketResource
    {
        if ($request->user() !== null && $request->user()->facility_id !== $queueTicket->facility_id && ! $request->user()->hasRole('administrateur')) {
            abort(404);
        }

        $this->authorize('update', $queueTicket);

        $queueTicket->update($request->validated());

        return new QueueTicketResource($queueTicket);
    }
}
