<?php

namespace App\Infrastructure\VectorSearch;

use App\Models\ContextFrame;
use Illuminate\Database\Eloquent\Collection;

interface VectorSearchInterface
{
    /**
     * @param array<int, float> $embedding
     * @return Collection<int, ContextFrame>
     */
    public function searchSimilar(array $embedding, int $userId, int $limit = 5, ?int $pillarId = null): Collection;
}
