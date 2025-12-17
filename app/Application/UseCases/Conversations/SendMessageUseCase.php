<?php

namespace App\Application\UseCases\Conversations;

use App\Domain\Repositories\ConversationSessionRepositoryInterface;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Infrastructure\LLM\ChatServiceInterface;
use App\Infrastructure\LLM\EmbeddingGeneratorInterface;
use App\Infrastructure\VectorSearch\VectorSearchInterface;
use App\Models\Message;

class SendMessageUseCase
{
    public function __construct(
        private MessageRepositoryInterface $messageRepository,
        private ConversationSessionRepositoryInterface $sessionRepository,
        private ChatServiceInterface $chatService,
        private VectorSearchInterface $vectorSearch,
        private EmbeddingGeneratorInterface $embeddingGenerator
    ) {}

    public function execute(int $userId, string $content): string
    {
        // 1. Guardar mensaje del usuario sin frame
        $userMessage = new Message([
            'user_id' => $userId,
            'role' => 'user',
            'content' => $content,
            'context_frame_id' => null,
        ]);
        $this->messageRepository->save($userMessage);

        // 2. Actualizar conversation session
        $session = $this->sessionRepository->updateOrCreate($userId, [
            'last_message_at' => now(),
            'is_being_processed' => false,
        ]);
        $session->incrementMessageCount();

        // 3. Obtener contexto relevante usando RAG
        $context = $this->getRelevantContext($userId, $content);

        // 4. Generar respuesta del LLM
        $systemPrompt = \App\Prompts\SystemPrompt::getManagerPersonalPrompt();

        $messages = [
            ['role' => 'user', 'content' => $content],
        ];

        if ($context) {
            $messages[] = ['role' => 'system', 'content' => "Contexto relevante:\n{$context}"];
        }

        $response = $this->chatService->chat($messages, $systemPrompt);

        // 5. Guardar respuesta de la IA
        $assistantMessage = new Message([
            'user_id' => $userId,
            'role' => 'assistant',
            'content' => $response,
            'context_frame_id' => null,
        ]);
        $this->messageRepository->save($assistantMessage);

        return $response;
    }

    private function getRelevantContext(int $userId, string $query): string
    {
        try {
            // Generar embedding de la query
            $queryEmbedding = $this->embeddingGenerator->generate($query);

            // Buscar frames similares
            $frames = $this->vectorSearch->searchSimilar($queryEmbedding, $userId, 3);

            if ($frames->isEmpty()) {
                return '';
            }

            // Construir contexto con summaries
            $contexts = $frames->map(fn($frame) => "Memoria: {$frame->summary}")->join("\n");

            return $contexts;
        } catch (\Exception $e) {
            // Si hay error en RAG, continuar sin contexto
            \Log::warning('Error getting relevant context for RAG', [
                'error' => $e->getMessage(),
                'user_id' => $userId,
            ]);
            return '';
        }
    }
}
