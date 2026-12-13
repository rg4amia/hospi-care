<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreNotificationRequest;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use App\Models\User;
use App\Notifications\Channels\DatabaseNotificationChannel;
use App\Notifications\Channels\EmailNotificationChannel;
use App\Notifications\Channels\SmsNotificationChannel;
use App\Notifications\NotificationMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NotificationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $query = Notification::query();

        if ($user !== null && ! $user->hasRole('administrateur')) {
            $query->where('user_id', $user->id);
        }

        return NotificationResource::collection($query->latest()->paginate(15)->withQueryString());
    }

    public function store(StoreNotificationRequest $request): JsonResponse
    {
        $recipient = User::query()->findOrFail($request->integer('recipient_id'));
        $message = new NotificationMessage(
            subject: $request->string('subject')->toString(),
            body: $request->string('body')->toString(),
            data: $request->validated('data') ?? [],
        );

        $channels = $request->validated('channels') ?? ['database', 'email'];
        foreach ($channels as $channel) {
            match ($channel) {
                'database' => app(DatabaseNotificationChannel::class)->send($recipient, $message),
                'email' => app(EmailNotificationChannel::class)->send($recipient, $message),
                'sms' => app(SmsNotificationChannel::class)->send($recipient, $message),
            };
        }

        $notification = Notification::query()
            ->where('user_id', $recipient->id)
            ->where('channel', 'database')
            ->latest()
            ->first();

        return response()->json(['data' => new NotificationResource($notification ?? Notification::query()->latest()->firstOrFail())], 201);
    }

    public function show(Request $request, Notification $notification): NotificationResource
    {
        $this->abortIfCrossUser($request, $notification);
        $this->authorize('view', $notification);

        return new NotificationResource($notification);
    }

    private function abortIfCrossUser(Request $request, Notification $notification): void
    {
        $user = $request->user();

        if ($user !== null && ! $user->hasRole('administrateur') && $user->id !== $notification->user_id) {
            abort(404);
        }
    }
}
