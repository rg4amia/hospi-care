<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Invoice::query()->with('lines');

        if ($user !== null && ! $user->hasRole('administrateur')) {
            $query->where('facility_id', $user->facility_id);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('number', 'like', "%{$search}%")
                    ->orWhereHas('lines', fn ($lineQuery) => $lineQuery->where('label', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return InvoiceResource::collection($query->orderByDesc('issued_at')->paginate(15)->withQueryString());
    }

    public function store(StoreInvoiceRequest $request): JsonResponse
    {
        $data = $request->validated();
        $lines = $data['lines'];
        unset($data['lines']);
        $data['facility_id'] = $request->user()?->facility_id;
        $data['paid_amount'] = 0;
        $data['balance_amount'] = $data['subtotal_amount'];

        $invoice = DB::transaction(function () use ($data, $lines): Invoice {
            $invoice = Invoice::create($data);

            foreach ($lines as $line) {
                InvoiceLine::create([
                    'invoice_id' => $invoice->id,
                    'label' => $line['label'],
                    'quantity' => $line['quantity'],
                    'unit_amount' => $line['unit_amount'],
                    'total_amount' => $line['quantity'] * $line['unit_amount'],
                ]);
            }

            return $invoice->load('lines');
        });

        return response()->json(['data' => new InvoiceResource($invoice)], 201);
    }

    public function show(Request $request, Invoice $invoice): InvoiceResource
    {
        $this->abortIfCrossFacility($request, $invoice);
        $this->authorize('view', $invoice);

        return new InvoiceResource($invoice->loadMissing('lines'));
    }

    private function abortIfCrossFacility(Request $request, Invoice $invoice): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->facility_id !== $invoice->facility_id) {
            abort(404);
        }
    }
}
