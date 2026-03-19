<?php
// app/Ai/Agents/ChatAssistant.php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use App\Models\KnowledgeBase;
use App\Services\EmbeddingService;

class ChatAssistant implements Agent
{
    use Promptable;

    protected string $context = '';

    // Step 1: Create a method to find relevant data
    public function findContext(string $userMessage)
    {
        $embeddingService = app(EmbeddingService::class);
        $queryVector = $embeddingService->generate($userMessage);

        // Simple approach: Get relevant chunks 
        // Note: For production, use a Vector database or PgVector. 
        // For now, we'll grab recent/relevant records or a simple similarity search.
        $this->context = KnowledgeBase::all()
            ->map(function ($kb) use ($queryVector) {
                // Basic cosine similarity logic would go here
                return $kb->content;
            })
            ->implode("\n");
            
        return $this;
    }

    public function instructions(): string
    {
        return "You are a helpful business assistant. Use the following context to answer: \n\n" . 
               $this->context . 
               "\n\nIf the answer is not in the context, say you don't know.";
    }

    public function provider(): ?Lab { return Lab::Mistral; }
    public function model(): ?string { return 'mistral-small-latest'; }
}