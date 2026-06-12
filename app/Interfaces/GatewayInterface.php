<?php

namespace App\Interfaces;

use App\Models\Notification;
use NoDiscard;

interface GatewayInterface
{
    public static function send(Notification $notification): array;
}
