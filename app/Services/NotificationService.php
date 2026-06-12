<?php

namespace App\Services;

use App\Enums\Priority;
use App\Enums\Status;
use App\Enums\Type;
use App\Http\Requests\SendNotificationsRequest;
use App\Models\Notification;
use App\Jobs\SendNotificationJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;

class NotificationService
{

    public function __construct(private QueueService $queueService) {}

    public function send(string $channel, string $text, array $users_ids, Priority $priority = Priority::NORMAL): array
    {
        $ids = [];
        DB::transaction(function () use ($channel, $text, $users_ids, $priority, &$ids) {
            foreach ($users_ids as $user_id) {
                $key = "notifications:{$user_id}:{$channel}:" . md5($text);
                if (Redis::get($key)) {
                    continue;
                }
                Redis::setex($key, 10, 1);
                $notification = Notification::create([
                    'channel' => $channel,
                    'user_id' => $user_id,
                    'text' => $text,
                    'priority' => $priority,
                ]);
                $this->queueService->publish([
                    'notification_id' => $notification->id,
                ], $notification->priority);
                $ids[] = $user_id;
            }
        });
        return $ids;
    }

    public function getHistory(int $user_id): array
    {
        return Notification::where('user_id', $user_id)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($n) => [
                'id' => $n->id,
                'channel' => $n->channel,
                'priority' => $n->priority,
                'status' => $n->status,
                'status_message' => $n->status_message,
                'text' => $n->text,
                'created_at' => $n->created_at->toDateTimeString(),
                'updated_at' => $n->updated_at->toDateTimeString(),
            ])
            ->toArray();
    }
}
