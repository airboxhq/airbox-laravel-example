<?php

use Airbox\AirboxException;
use Airbox\Laravel\Facades\Airbox;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/send-text', function () {
    try {
        $data = Airbox::messages()->sendText([
            'to' => '+77011234567',
            'body' => 'Hello! Your order #1042 is ready, and you can pick it up today until 8 pm.',
            'channel' => 'whatsapp',
        ], ['idempotency_key' => 'order-1042']);
    } catch (AirboxException $error) {
        abort(502, "{$error->errorCode}: {$error->getMessage()} ({$error->requestId})");
    }

    return response()->json($data);
});
