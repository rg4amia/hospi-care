<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PaymentsController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Payment::class);

        $items = Payment::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/payments/index', [
            'payments' => PaymentResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
