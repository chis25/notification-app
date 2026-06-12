<?php

namespace App\Gateways;

use App\Enums\Status;
use App\Interfaces\GatewayInterface;
use App\Models\Notification;
use Exception;
use Override;

class EmailGateway implements GatewayInterface
{

    #[Override]
    public static function send(Notification $notification): array
    {
        if (rand(1, 100) <= 10) return throw new Exception(__CLASS__ . " Error!");
        $status = Status::SENT;
        if (rand(1, 100) <= 70) $status = Status::DELIVERED;
        return ['status' => $status, 'message' => ''];
    }
}
