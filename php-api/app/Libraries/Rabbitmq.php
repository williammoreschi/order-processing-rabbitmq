<?php

namespace App\Libraries;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class Rabbitmq
{
    private $channel;

    public function __construct()
    {
        $connection = new AMQPStreamConnection(
            'rabbitmq',
            5672,
            'guest',
            'guest'
        );

        $this->channel = $connection->channel();
    }

    public function publish($queue, $data)
    {
        $msg = new AMQPMessage(json_encode($data), [
            'delivery_mode' => 2
        ]);

        $this->channel->basic_publish($msg, '', $queue);
    }
}