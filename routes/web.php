<?php

use Airbox\Laravel\Facades\Airbox;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/send-text', function () {
    $data = Airbox::messages()->send([
        'to' => '+77011234567',
        'channel' => 'whatsapp',
        'type' => 'text',
        'text' => [
            'body' => 'Hello! Your order #1042 is ready, and you can pick it up today until 8 pm.',
        ],
    ], ['idempotency_key' => 'order-1042']);

    return response()->json($data);
});
