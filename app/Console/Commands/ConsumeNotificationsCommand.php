<?php

namespace App\Console\Commands;

use App\Enums\Status;
use App\Models\Notification;
use App\Services\NotificationService;
use App\Services\QueueService;
use Exception;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Exchange\AMQPExchangeType;
use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Wire\AMQPTable;

#[Signature('notifications:consume')]
class ConsumeNotificationsCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(QueueService $queueService)
    {
        $queueService->consume(function ($msg) {
            Redis::throttle('ratelimit')
                ->allow(100)
                ->every(1)
                ->then(
                    function () use ($msg) {
                        $data = json_decode($msg->body, true);
                        $notification = Notification::findOrFail($data['notification_id']);
                        try {
                            $response = call_user_func([$notification->channel->getGatewayClass(), 'send'], $notification);
                            $notification->setStatus($response["status"], $response["message"]);
                            $msg->ack();
                        } catch (\Exception $e) {
                            $notification->incrementRetry();
                            if ($notification->retry_count >= 10) {
                                $notification->setStatus(Status::FAILED, $e->getMessage());
                                $msg->ack();
                                return;
                            }
                            $msg->nack(true);
                        }
                    },
                    function ($msg) {
                        $msg->nack(true);
                        sleep(1);
                    }
                );
        });
    }
}
