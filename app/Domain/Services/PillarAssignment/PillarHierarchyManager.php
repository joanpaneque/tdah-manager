<?php

namespace App\Domain\Services\PillarAssignment;

use App\Domain\Repositories\PillarRepositoryInterface;
use Illuminate\Support\Str;

class PillarHierarchyManager
{
    public function __construct(
        private PillarRepositoryInterface $pillarRepository
    ) {}

    public function normalizeSlug(string $name): string
    {
        return Str::slug($name);
    }

    public function createPillarPath(array $pathNames, int $userId): array
    {
        $pillars = [];
        $parentId = null;

        foreach ($pathNames as $name) {
            $slug = $this->normalizeSlug($name);
            
            $pillar = $this->pillarRepository->findBySlug($slug, $userId, $parentId);
            
            if (!$pillar) {
                $pillar = $this->pillarRepository->create([
                    'user_id' => $userId,
                    'parent_id' => $parentId,
                    'name' => $name,
                    'slug' => $slug,
                    'type' => $this->determineType($name),
                ]);
            }

            $pillars[] = $pillar;
            $parentId = $pillar->id;
        }

        return $pillars;
    }

    private function determineType(string $name): string
    {
        // Lógica simple para determinar tipo
        // Se puede mejorar con análisis más sofisticado
        $lowerName = strtolower($name);
        
        if (in_array($lowerName, ['finanzas', 'trabajo', 'estudios', 'familia', 'amistades', 'salud', 'hobbies'])) {
            return 'category';
        }

        // Si parece nombre propio (primera letra mayúscula, no es categoría conocida)
        if (ctype_upper($name[0]) && strlen($name) > 2) {
            return 'person';
        }

        return 'custom';
    }

    public function buildFullPath(array $pillarIds, int $userId): string
    {
        $path = [];
        
        foreach ($pillarIds as $pillarId) {
            $pillar = $this->pillarRepository->findById($pillarId);
            if ($pillar && $pillar->user_id === $userId) {
                $path[] = $pillar->name;
            }
        }

        return implode(' → ', $path);
    }
}
