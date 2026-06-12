<?php

namespace App\Enums;

use App\Gateways\EmailGateway;
use App\Gateways\SmsGateway;

enum Channel: string
{
    case SMS = 'sms';
    case EMAIL = 'email';
    public function getGatewayClass(): string
    {
        return match ($this) {
            self::SMS => SmsGateway::class,
            self::EMAIL => EmailGateway::class,
        };
    }
}
