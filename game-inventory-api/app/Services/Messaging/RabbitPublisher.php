<?php

namespace App\Services\Messaging;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class RabbitPublisher
{
    public function __construct(private array $cfg) {}

    public static function make(): self
    {
        return new self(config('rabbitmq'));
    }

    public function publish(string $routingKey, array $payload): void
    {
        $conn = new AMQPStreamConnection($this->cfg['host'], $this->cfg['port'], $this->cfg['user'], $this->cfg['pass']);
        $ch = $conn->channel();
        $ch->exchange_declare($this->cfg['exchange'], 'topic', false, true, false);
        $msg = new AMQPMessage(json_encode($payload, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
        $ch->basic_publish($msg, $this->cfg['exchange'], $routingKey);
        $ch->close();
        $conn->close();
    }
}
