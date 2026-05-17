<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Services\WhatsAppService;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-whatsapp', function () {

    $response = app(WhatsAppService::class)->sendMessage('01279978123', 'Hello Hereza from Gym System!');

    dd($response);
});