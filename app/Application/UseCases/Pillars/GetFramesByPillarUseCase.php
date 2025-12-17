<?php

namespace App\Application\UseCases\Pillars;

use App\Domain\Repositories\ContextFrameRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GetFramesByPillarUseCase
{
    public function __construct(
        private ContextFrameRepositoryInterface $frameRepository
    ) {}

    /**
     * @return Collection<int, \App\Models\ContextFrame>
     */
    public function execute(int $pillarId, int $userId): Collection
    {
        return $this->frameRepository->findByPillar($pillarId, $userId);
    }
}
