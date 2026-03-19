<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class ChatController extends Controller
{
    public function ask(Request $request)
    {
        $validated = $request->validate(['message' => 'required|string|max:500']);

        try {
            $pythonHost = env('PYTHON_HOST', 'python-ai');  // Docker service name
            $pythonPort = env('PYTHON_PORT', 6010);

            $pythonTimeout = (float) env('PYTHON_TIMEOUT', 60);
            $pythonConnectTimeout = (float) env('PYTHON_CONNECT_TIMEOUT', 5);

            $client = new Client([
                'timeout' => $pythonTimeout,
                'connect_timeout' => $pythonConnectTimeout,
            ]);
            $resp = $client->post("http://{$pythonHost}:{$pythonPort}/ask", [
                'json' => ['message' => $validated['message']]
            ]);
            $data = json_decode($resp->getBody(), true);
            if (!is_array($data)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid response from AI service',
                ], 502);
            }

            if (($data['error'] ?? null) !== null) {
                return response()->json([
                    'success' => false,
                    'error' => (string) $data['error'],
                ], 502);
            }

            return response()->json([
                'success' => true,
                'response' => (string) ($data['response'] ?? ''),
            ]);
        } catch (GuzzleException $e) {
            $message = $e->getMessage();
            $isTimeout = str_contains($message, 'cURL error 28') || str_contains($message, 'Operation timed out');

            return response()->json([
                'success' => false,
                'error' => $isTimeout
                    ? 'AI service timed out. Please try a shorter question or increase PYTHON_TIMEOUT.'
                    : $message,
            ], 504);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    private function getEmbedding(string $text): array
    {
        $client = new Client([
            'base_uri' => env('OLLAMA_HOST', 'http://localhost:11434'),
            'headers' => ['Content-Type' => 'application/json'],
            'connect_timeout' => 5,
            'timeout' => 30,
        ]);

        $response = $client->post('/api/embed', [
            'json' => [
                'model' => 'embeddinggemma:latest',
                'input' => $text,
            ]
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['embeddings'][0] ?? [];
    }

    private function buildPrompt(array $faq, string $userQuestion): string
    {
        return "You are a friendly and helpful customer support assistant. 
Use the FAQ information below to answer the customer's question naturally and concisely.\n\n" .
        "FAQ Information:\nQuestion: {$faq['question']}\nAnswer: {$faq['answer']}\n\n" .
        "Customer Question: {$userQuestion}\n\nHelpful Response:";
    }

    private function callLLM(string $prompt): ?string
    {
        $client = new Client([
            'base_uri' => env('OLLAMA_HOST', 'http://localhost:11434'),
            'headers' => ['Content-Type' => 'application/json'],
            'connect_timeout' => 5,
            'timeout' => 60,
        ]);

        $response = $client->post('/api/generate', [
            'json' => [
                'model' => 'llama3:latest',
                'prompt' => $prompt,
                'stream' => false,
                'options' => [
                    'num_predict' => 160,
                    'temperature' => 0.2,
                ]
            ]
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['response'] ?? null;
    }

    function cosineSimilarity($vecA, $vecB) {
        if (empty($vecA) || empty($vecB)) {
            return 0;
        }

        $len1 = count($vecA);
        $len2 = count($vecB);
        $len = min($len1, $len2);

        if ($len === 0) {
            return 0;
        }
        
        $dotProduct = 0;
        $mag1 = 0;
        $mag2 = 0;
        
        for ($i = 0; $i < $len; $i++) {
            $v1 = (float) ($vecA[$i] ?? 0);
            $v2 = (float) ($vecB[$i] ?? 0);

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
}