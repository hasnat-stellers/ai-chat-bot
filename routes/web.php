<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('index');
});



// API endpoint for chat
Route::post('/api/chat', [ChatController::class, 'ask']);

Route::get('/test-faq', function () {

    $keys = Redis::keys('faq:*');

    $prefix = (string) config('database.redis.options.prefix', '');

    $items = [];

    foreach ($keys as $key) {

        $normalizedKey = $prefix !== '' && str_starts_with($key, $prefix)
            ? substr($key, strlen($prefix))
            : $key;

        $faq = json_decode(Redis::get($normalizedKey), true);

        if (!$faq) {
            continue;
        }

        if (isset($faq['vector'])) {
            $faq['vector_length'] = is_array($faq['vector']) ? count($faq['vector']) : null;
        }

        $items[$key] = $faq;
    }

    return response()->json([
        'success' => true,
        'count' => count($items),
        'keys' => array_values($keys),
        'items' => $items,
    ]);

});

Route::get('/test-ollama', function () {
    try {
        $client = new Client([
            'base_uri' => env('OLLAMA_HOST', 'http://localhost:11434'),
            'headers' => ['Content-Type' => 'application/json'],
            'connect_timeout' => 3,
            'timeout' => 10,
        ]);

        $resp = $client->get('/api/tags');
        $data = json_decode($resp->getBody(), true);

        return response()->json([
            'success' => true,
            'ollama_host' => env('OLLAMA_HOST', 'http://localhost:11434'),
            'models' => $data['models'] ?? $data,
        ]);
    } catch (GuzzleException $e) {
        return response()->json([
            'success' => false,
            'ollama_host' => env('OLLAMA_HOST', 'http://localhost:11434'),
            'error' => $e->getMessage(),
        ], 502);
    }
});

// Helper function for cosine similarity
function cosineSimilarity($vec1, $vec2) {
    if (empty($vec1) || empty($vec2)) {
        return 0;
    }

    $len1 = count($vec1);
    $len2 = count($vec2);
    $len = min($len1, $len2);

    if ($len === 0) {
        return 0;
    }
    
    $dotProduct = 0;
    $mag1 = 0;
    $mag2 = 0;
    
    for ($i = 0; $i < $len; $i++) {
        $v1 = (float) ($vec1[$i] ?? 0);
        $v2 = (float) ($vec2[$i] ?? 0);

        $dotProduct += $v1 * $v2;
        $mag1 += $v1 * $v1;
        $mag2 += $v2 * $v2;
    }
    
    $mag1 = sqrt($mag1);
    $mag2 = sqrt($mag2);
    
    if ($mag1 == 0 || $mag2 == 0) {
        return 0;
    }
    
    return $dotProduct / ($mag1 * $mag2);
}

require __DIR__.'/test.php';