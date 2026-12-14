<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $term = $request->string('q')->trim()->toString();

        return response()->json([
            'data' => [
                'patients' => Patient::query()->where('first_name', 'like', "%{$term}%")->orWhere('last_name', 'like', "%{$term}%")->limit(5)->get(),
                'appointments' => Appointment::query()->where('reference', 'like', "%{$term}%")->limit(5)->get(),
                'consultations' => Consultation::query()->where('reference', 'like', "%{$term}%")->limit(5)->get(),
            ],
        ]);
    }
}
