<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $query = Payment::query();

        if ($user !== null && ! $user->hasRole('administrateur')) {
            $query->where('facility_id', $user->facility_id);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('transaction_reference', 'like', "%{$search}%");
            });
        }

        return PaymentResource::collection($query->orderByDesc('paid_at')->paginate(15)->withQueryString());
    }

    public function store(StorePaymentRequest $request): JsonResponse
    {
        $data = $request->validated();
        $invoice = Invoice::query()->findOrFail($data['invoice_id']);

        if ($request->user() !== null && ! $request->user()->hasRole('administrateur') && $request->user()->facility_id !== $invoice->facility_id) {
            abort(404);
        }

        $payment = DB::transaction(function () use ($data, $invoice): Payment {
            $payment = Payment::create([
                'facility_id' => $invoice->facility_id,
                ...$data,
            ]);

            $invoice->paid_amount += $payment->amount;
            $invoice->balance_amount = max(0, $invoice->subtotal_amount - $invoice->paid_amount);
            if ($invoice->balance_amount === 0) {
                $invoice->status = 'Payée';
                $invoice->paid_at = $payment->paid_at ?? now();
            } elseif ($invoice->paid_amount > 0) {
                $invoice->status = 'Partiellement payée';
            }
            $invoice->save();

            return $payment;
        });

        return response()->json(['data' => new PaymentResource($payment)], 201);
    }
}
