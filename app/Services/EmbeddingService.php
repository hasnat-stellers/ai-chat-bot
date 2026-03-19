<?php
namespace App\Services;

use Laravel\Ai\Ai;
use Laravel\Ai\Enums\Lab;

class EmbeddingService
{
    public function generate(string $text): array
    {
        $response = Ai::embeddings([$text])
            ->provider(Lab::Mistral)
            ->model('mistral-embed')
            ->get();

        return $response->embeddings[0] ?? [];
    }
}