<?php

namespace App\Infrastructure\VectorSearch;

use App\Domain\Repositories\ContextFrameRepositoryInterface;
use App\Models\ContextFrame;
use Illuminate\Database\Eloquent\Collection;

class PgVectorSearchService implements VectorSearchInterface
{
    public function __construct(
        private ContextFrameRepositoryInterface $frameRepository
    ) {}

    /**
     * @param array<int, float> $embedding
     * @return Collection<int, ContextFrame>
     */
    public function searchSimilar(array $embedding, int $userId, int $limit = 5, ?int $pillarId = null): Collection
    {
        $frames = $this->frameRepository->findBySimilarity($embedding, $userId, $limit);

        if ($pillarId !== null) {
            return $frames->filter(function ($frame) use ($pillarId) {
                return $frame->pillars->contains('id', $pillarId);
            });
        }

        return $frames;
    }
}
