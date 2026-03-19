<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/test-mistral', function () {

    $response = Http::withHeaders([
        'Content-Type' => 'application/json',
        'Authorization' => 'Bearer ' . env('MISTRAL_API_KEY'),
    ])->post('https://api.mistral.ai/v1/conversations', [
        "agent_id" => "ag_019ce87b8ffc7396892462a1853b3bbd",
        "inputs" => [
            [
                "role" => "user",
                "content" => "Hello!"
            ]
        ]
    ]);

    return $response->json();
});