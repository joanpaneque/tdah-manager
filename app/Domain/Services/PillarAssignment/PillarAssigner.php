<?php

namespace App\Domain\Services\PillarAssignment;

use App\Domain\Repositories\PillarRepositoryInterface;
use App\Infrastructure\LLM\PromptServiceInterface;
use App\Models\ContextFrame;
use App\Models\Message;

class PillarAssigner
{
    public function __construct(
        private PromptServiceInterface $promptService,
        private PillarRepositoryInterface $pillarRepository,
        private PillarHierarchyManager $hierarchyManager
    ) {}

    /**
     * @param array<Message> $messages
     */
    public function assignToFrame(ContextFrame $frame, array $messages): void
    {
        $pillarPaths = $this->analyzePillars($messages, $frame->user_id);

        foreach ($pillarPaths as $path) {
            $pillars = $this->hierarchyManager->createPillarPath($path, $frame->user_id);
            
            // Asignar frame al último pilar de la jerarquía (el más específico)
            if (!empty($pillars)) {
                $finalPillar = end($pillars);
                $frame->pillars()->attach($finalPillar->id, [
                    'relevance_score' => $this->calculateRelevanceScore($path, $messages),
                ]);
            }
        }
    }

    /**
     * @param array<Message> $messages
     * @return array<array<string>>
     */
    private function analyzePillars(array $messages, int $userId): array
    {
        $conversationText = $this->formatMessagesForLLM($messages);

        $schema = \App\Prompts\PillarAnalysisPrompt::getSchema();

        $prompt = \App\Prompts\PillarAnalysisPrompt::getPrompt() . "\n\nConversación:\n{$conversationText}";

        $result = $this->promptService->executeStructured($prompt, $schema, $conversationText);

        return $result['pillar_paths'] ?? [];
    }

    /**
     * @param array<Message> $messages
     */
    private function formatMessagesForLLM(array $messages): string
    {
        $formatted = [];
        foreach ($messages as $message) {
            $role = $message->role === 'user' ? 'Usuario' : 'IA';
            $formatted[] = "{$role}: {$message->content}";
        }

        return implode("\n", $formatted);
    }

    /**
     * @param array<string> $path
     * @param array<Message> $messages
     */
    private function calculateRelevanceScore(array $path, array $messages): float
    {
        // Score simple basado en longitud del path y frecuencia de menciones
        $pathString = implode(' ', $path);
        $content = strtolower(implode(' ', array_map(fn($m) => $m->content, $messages)));
        
        $matches = 0;
        foreach ($path as $segment) {
            if (str_contains($content, strtolower($segment))) {
                $matches++;
            }
        }

        // Score entre 0.5 y 1.0 basado en matches
        return 0.5 + (($matches / count($path)) * 0.5);
    }
}
