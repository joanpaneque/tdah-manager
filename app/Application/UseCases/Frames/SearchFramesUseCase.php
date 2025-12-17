<?php

namespace App\Application\UseCases\Frames;

use App\Domain\Repositories\ContextFrameRepositoryInterface;
use App\Infrastructure\LLM\EmbeddingGeneratorInterface;
use App\Infrastructure\VectorSearch\VectorSearchInterface;
use Illuminate\Database\Eloquent\Collection;

class SearchFramesUseCase
{
    public function __construct(
        private EmbeddingGeneratorInterface $embeddingGenerator,
        private VectorSearchInterface $vectorSearch
    ) {}

    /**
     * @return Collection<int, \App\Models\ContextFrame>
     */
    public function execute(int $userId, string $query, ?int $pillarId = null, int $limit = 5): Collection
    {
        // Generar embedding de la query
        $queryEmbedding = $this->embeddingGenerator->generate($query);

        // Buscar frames similares
        return $this->vectorSearch->searchSimilar($queryEmbedding, $userId, $limit, $pillarId);
    }
}
