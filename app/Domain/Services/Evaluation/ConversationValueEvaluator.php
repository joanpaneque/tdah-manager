<?php

namespace App\Domain\Services\Evaluation;

use App\Domain\ValueObjects\ValueEvaluationResult;
use App\Infrastructure\LLM\PromptServiceInterface;
use App\Models\Message;

class ConversationValueEvaluator
{
    public function __construct(
        private PromptServiceInterface $promptService
    ) {}

    /**
     * @param array<Message> $messages
     */
    public function evaluate(array $messages): ValueEvaluationResult
    {
        // Filtro rápido
        if (!$this->passesQuickFilter($messages)) {
            \Log::info('Conversation failed quick filter', [
                'messages_count' => count($messages),
            ]);
            return ValueEvaluationResult::noValue('No pasa filtro básico (muy pocos mensajes o contenido trivial)');
        }

        \Log::info('Conversation passed quick filter, evaluating with LLM', [
            'messages_count' => count($messages),
        ]);

        // Evaluación con LLM
        $result = $this->evaluateWithLLM($messages);
        
        \Log::info('LLM evaluation result', [
            'has_value' => $result->hasValue(),
            'score' => $result->score(),
            'reason' => $result->reason(),
        ]);
        
        return $result;
    }

    /**
     * @param array<Message> $messages
     */
    private function passesQuickFilter(array $messages): bool
    {
        if (count($messages) < 2) {
            return false;
        }

        $totalWords = 0;
        foreach ($messages as $message) {
            $totalWords += str_word_count($message->content);
        }

        // Mínimo 20 palabras totales
        if ($totalWords < 20) {
            return false;
        }

        // Verificar que no sea solo saludos/despedidas
        $trivialWords = ['hola', 'gracias', 'ok', 'vale', 'adiós', 'bye'];
        $content = strtolower(implode(' ', array_map(fn($m) => $m->content, $messages)));
        
        $trivialCount = 0;
        foreach ($trivialWords as $word) {
            if (str_contains($content, $word)) {
                $trivialCount++;
            }
        }

        // Si más del 50% del contenido son palabras triviales, descartar
        return $trivialCount < count($trivialWords) / 2;
    }

    /**
     * @param array<Message> $messages
     */
    private function evaluateWithLLM(array $messages): ValueEvaluationResult
    {
        $conversationText = $this->formatMessagesForLLM($messages);

        $schema = \App\Prompts\ValueEvaluationPrompt::getSchema();

        $prompt = \App\Prompts\ValueEvaluationPrompt::getPrompt() . "\n\nConversación:\n{$conversationText}";

        $result = $this->promptService->executeStructured($prompt, $schema, $conversationText);
        
        \Log::info('LLM structured output', [
            'has_value' => $result['has_value'] ?? null,
            'value_score' => $result['value_score'] ?? null,
            'reason' => $result['reason'] ?? null,
            'threshold' => 0.6,
        ]);

        if ($result['has_value'] && $result['value_score'] > 0.6) {
            return ValueEvaluationResult::withValue(
                score: $result['value_score'],
                reason: $result['reason'],
                topics: $result['topics'] ?? [],
                containsActionableInfo: $result['contains_actionable_info'] ?? false
            );
        }

        return ValueEvaluationResult::noValue($result['reason'] ?? 'No tiene suficiente valor');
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
}
