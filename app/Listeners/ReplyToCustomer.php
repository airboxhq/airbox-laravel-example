<?php

namespace App\Listeners;

use Airbox\Laravel\Events\MessageReceived;
use Airbox\Laravel\Facades\Airbox;

class ReplyToCustomer
{
    public function handle(MessageReceived $event): void
    {
        Airbox::messages()->sendText([
            'to' => $event->data['from'],
            'channel' => $event->data['channel'],
            'body' => 'Thanks, we got your message.',
        ]);
    }
}
