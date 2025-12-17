<?php

namespace App\Domain\Repositories;

use App\Models\ContextFrame;
use Illuminate\Database\Eloquent\Collection;

interface ContextFrameRepositoryInterface
{
    public function create(array $data): ContextFrame;

    /**
     * @param array<int, float> $embedding
     * @return Collection<int, ContextFrame>
     */
    public function findBySimilarity(array $embedding, int $userId, int $limit = 5): Collection;

    /**
     * @return Collection<int, ContextFrame>
     */
    public function findByPillar(int $pillarId, int $userId): Collection;

    /**
     * @return Collection<int, ContextFrame>
     */
    public function findClosed(int $userId): Collection;

    public function findById(int $id): ?ContextFrame;
}
