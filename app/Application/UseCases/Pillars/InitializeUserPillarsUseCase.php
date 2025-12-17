<?php

namespace App\Application\UseCases\Pillars;

use App\Domain\Repositories\PillarRepositoryInterface;

class InitializeUserPillarsUseCase
{
    public function __construct(
        private PillarRepositoryInterface $pillarRepository
    ) {}

    public function execute(int $userId): void
    {
        $basePillars = [
            ['name' => 'Finanzas', 'type' => 'category'],
            ['name' => 'Trabajo', 'type' => 'category'],
            ['name' => 'Estudios', 'type' => 'category'],
            ['name' => 'Familia', 'type' => 'category'],
            ['name' => 'Amistades', 'type' => 'category'],
            ['name' => 'Salud', 'type' => 'category'],
            ['name' => 'Hobbies', 'type' => 'category'],
        ];

        foreach ($basePillars as $pillarData) {
            $slug = \Illuminate\Support\Str::slug($pillarData['name']);
            
            // Verificar si ya existe
            $existing = $this->pillarRepository->findBySlug($slug, $userId);
            
            if (!$existing) {
                $this->pillarRepository->create([
                    'user_id' => $userId,
                    'parent_id' => null,
                    'name' => $pillarData['name'],
                    'slug' => $slug,
                    'type' => $pillarData['type'],
                ]);
            }
        }
    }
}
