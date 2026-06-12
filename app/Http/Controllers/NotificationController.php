<?php

namespace App\Http\Controllers;

use App\Enums\Priority;
use App\Enums\Type;
use App\Http\Requests\SendNotificationsRequest;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $notificationService) {}

    public function send(SendNotificationsRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $users_ids = $this->notificationService->send(
            $validated['channel'],
            $validated['text'],
            $validated['users_ids'],
            Priority::tryFrom($validated['priority'] ?? '') ?? Priority::NORMAL,
        );

        return response()->json([
            'status' => 'ok',
            'users_count' => count($users_ids),
            'users' => $users_ids,
        ], Response::HTTP_ACCEPTED);
    }

    public function history(int $user_id): JsonResponse
    {
        $history = $this->notificationService->getHistory($user_id);
        return response()->json($history);
    }
}
