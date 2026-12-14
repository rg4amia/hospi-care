<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InvoicesController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Invoice::class);

        $items = Invoice::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/invoices/index', [
            'invoices' => InvoiceResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
