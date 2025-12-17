<?php

namespace App\Domain\Repositories;

use App\Models\Pillar;
use Illuminate\Database\Eloquent\Collection;

interface PillarRepositoryInterface
{
    public function create(array $data): Pillar;

    public function findBySlug(string $slug, int $userId, ?int $parentId = null): ?Pillar;

    /**
     * @return Collection<int, Pillar>
     */
    public function findChildren(int $parentId, int $userId): Collection;

    /**
     * @return Collection<int, Pillar>
     */
    public function findTree(int $userId): Collection;

    /**
     * @return Collection<int, Pillar>
     */
    public function findRoots(int $userId): Collection;

    public function findById(int $id): ?Pillar;
}
