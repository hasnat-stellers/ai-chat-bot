<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\EmbeddingService;

class KnowledgeBase extends Model
{

    protected static function booted()
    {
        static::saving(function ($knowledge) {
            if ($knowledge->isDirty('content')) {
                $embeddingService = app(EmbeddingService::class);
                $knowledge->embedding = $embeddingService->generate($knowledge->content);
            }
        });
    }

    protected $fillable = [
        'title',
        'category',
        'content',
        'embedding',
    ];

    protected $casts = [
        'embedding' => 'array', // automatically cast JSON to array
    ];
}
