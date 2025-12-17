<?php

namespace App\Application\UseCases\Pillars;

use App\Domain\Repositories\PillarRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GetPillarTreeUseCase
{
    public function __construct(
        private PillarRepositoryInterface $pillarRepository
    ) {}

    /**
     * @return Collection<int, \App\Models\Pillar>
     */
    public function execute(int $userId): Collection
    {
        return $this->pillarRepository->findTree($userId);
    }
}
