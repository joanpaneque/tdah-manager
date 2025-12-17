<?php

namespace App\Application\UseCases\Pillars;

use App\Domain\Repositories\ContextFrameRepositoryInterface;
use App\Domain\Repositories\PillarRepositoryInterface;
use App\Infrastructure\LLM\ChatServiceInterface;

class GenerateProactiveSuggestionsUseCase
{
    public function __construct(
        private ContextFrameRepositoryInterface $frameRepository,
        private PillarRepositoryInterface $pillarRepository,
        private ChatServiceInterface $chatService
    ) {}

    /**
     * @return array<string>
     */
    public function execute(int $userId): array
    {
        // Obtener frames recientes
        $recentFrames = $this->frameRepository->findClosed($userId)
            ->take(10);

        if ($recentFrames->isEmpty()) {
            return [];
        }

        // Construir contexto
        $context = $recentFrames->map(fn($frame) => $frame->summary)->join("\n");

        $prompt = "Basándote en estas memorias recientes del usuario, genera 3-5 sugerencias proactivas 
útiles y relevantes. Las sugerencias deben ser específicas y accionables.

Memorias recientes:
{$context}

Retorna solo las sugerencias, una por línea, sin numeración.";

        $response = $this->chatService->chat([
            ['role' => 'user', 'content' => $prompt],
        ]);

        // Dividir en array de sugerencias
        return array_filter(
            array_map('trim', explode("\n", $response)),
            fn($suggestion) => !empty($suggestion)
        );
    }
}
