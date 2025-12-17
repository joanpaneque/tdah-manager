<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\PillarRepositoryInterface;
use App\Models\Pillar;
use Illuminate\Database\Eloquent\Collection;

class EloquentPillarRepository implements PillarRepositoryInterface
{
    public function create(array $data): Pillar
    {
        return Pillar::create($data);
    }

    public function findBySlug(string $slug, int $userId, ?int $parentId = null): ?Pillar
    {
        $query = Pillar::where('user_id', $userId)
            ->where('slug', $slug);

        if ($parentId !== null) {
            $query->where('parent_id', $parentId);
        } else {
            $query->whereNull('parent_id');
        }

        return $query->first();
    }

    public function findChildren(int $parentId, int $userId): Collection
    {
        return Pillar::where('user_id', $userId)
            ->where('parent_id', $parentId)
            ->orderBy('name')
            ->get();
    }

    public function findTree(int $userId): Collection
    {
        return Pillar::where('user_id', $userId)
            ->with('children')
            ->orderBy('name')
            ->get();
    }

    public function findRoots(int $userId): Collection
    {
        return Pillar::where('user_id', $userId)
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): ?Pillar
    {
        return Pillar::find($id);
    }
}
