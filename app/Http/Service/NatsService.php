<?php
// app/Services/NatsPublisherService.php

namespace App\Http\Service;

use Basis\Nats\Client;
use Basis\Nats\Configuration;
use Basis\Nats\Message;

class NatsService
{
    protected $client;

    public function __construct()
    {
        // you can override any default configuraiton key using constructor
        $configuration = new Configuration(
            host: env("NATS_URL"),
            port: env("NATS_PORT"),
            user: env("NATS_USERNAME"),
            pass: env("NATS_SECRET"),
        );

        // delay configuration options are changed via setters
        // default delay mode is constant - first retry be in 1ms, second in 1ms, third in 1ms
        $configuration->setDelay(0.001);

        // linear delay mode - first retry be in 1ms, second in 2ms, third in 3ms, fourth in 4ms, etc...
        $configuration->setDelay(0.001, Configuration::DELAY_LINEAR);

        // exponential delay mode - first retry be in 10ms, second in 100ms, third in 1s, fourth if 10 seconds, etc...
        $configuration->setDelay(0.01, Configuration::DELAY_EXPONENTIAL);


        $this->client = new Client($configuration);
    }

    public function publish(string $subject, string $message): void
    {
        $queue = $this->client->subscribe($subject);

        $this->client->publish($subject, $message);
    }
}
