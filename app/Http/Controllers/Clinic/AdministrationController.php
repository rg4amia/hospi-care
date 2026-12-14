<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdateFacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdministrationController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $facility = $request->user()?->facility;

        abort_if($facility === null, 404);

        $this->authorize('update', $facility);

        return Inertia::render('clinic/administration', [
            'facility' => [
                'id' => $facility->id,
                'name' => $facility->name,
                'code' => $facility->code,
                'opening_hours' => $facility->opening_hours ?? [],
                'holidays' => $facility->holidays ?? [],
            ],
        ]);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $this->authorize('update', $facility);

        $validated = $request->validated();

        $facility->update([
            'opening_hours' => collect($validated['opening_hours'] ?? [])
                ->map(static fn (array $openingHour): array => [
                    'day' => $openingHour['day'],
                    'opening_time' => $openingHour['opening_time'] ?? '',
                    'closing_time' => $openingHour['closing_time'] ?? '',
                    'is_closed' => (bool) ($openingHour['is_closed'] ?? false),
                ])
                ->values()
                ->all(),
            'holidays' => collect(preg_split('/\r\n|\r|\n/', (string) ($validated['holidays_text'] ?? '')))
                ->map(static fn (string $line): string => trim($line))
                ->filter()
                ->map(static function (string $line): array {
                    [$date, $label] = array_pad(explode('|', $line, 2), 2, '');

                    return [
                        'date' => trim($date),
                        'label' => trim($label),
                    ];
                })
                ->filter(static fn (array $holiday): bool => $holiday['date'] !== '' && $holiday['label'] !== '')
                ->values()
                ->all(),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Administration settings updated.')]);

        return to_route('clinic.administration');
    }
}
