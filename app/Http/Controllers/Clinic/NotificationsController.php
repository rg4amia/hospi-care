<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotificationsController extends Controller
{
    public function index(Request $request): Response
    {
        $items = Notification::query()->latest()->paginate(15)->withQueryString();

        return Inertia::render('clinic/notifications/index', [
            'notifications' => NotificationResource::collection($items),
            'filters' => $request->only([]),
        ]);
    }
}
