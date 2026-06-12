<?php

namespace App\Services;

use App\Enums\Priority;
use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Exchange\AMQPExchangeType;
use PhpAmqpLib\Message\AMQPMessage;
use PhpAmqpLib\Wire\AMQPTable;

class QueueService
{

    private AMQPStreamConnection $connection;
    private AMQPChannel $channel;
    private const EXCHANGE_NAME = 'laravel13';
    private const QUEUE_NAME = 'notifications';

    public function __construct()
    {
        $this->connection = new AMQPStreamConnection(
            config('rabbitmq.host'),
            config('rabbitmq.port'),
            config('rabbitmq.user'),
            config('rabbitmq.password'),
            config('rabbitmq.vhost'),
        );
        $this->channel = $this->connection->channel();
        $this->channel->exchange_declare(
            self::EXCHANGE_NAME,
            AMQPExchangeType::DIRECT,
            false,
            true,
            false
        );
        $this->channel->queue_declare(
            self::QUEUE_NAME,
            false,
            true,
            false,
            false,
            false,
            new AMQPTable(['x-max-priority' => 3])
        );
        $this->channel->queue_bind(self::QUEUE_NAME, self::EXCHANGE_NAME);
    }

    public function publish(array $data, Priority $priority): void
    {
        $message = new AMQPMessage(
            json_encode($data),
            [
                'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
                'priority' => $priority->getPriority(),
            ]
        );
        $this->channel->basic_publish(
            $message,
            self::EXCHANGE_NAME
        );
    }

    public function consume(callable $callback): void
    {
        $this->channel->basic_consume(
            self::QUEUE_NAME,
            '',
            false,
            false,
            false,
            false,
            $callback,
        );
        $this->channel->consume();
    }

    public function __destruct()
    {
        $this->channel->close();
        $this->connection->close();
    }
}
