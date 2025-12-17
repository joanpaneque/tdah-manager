<?php

namespace App\Application\UseCases\Frames;

use App\Domain\Repositories\ContextFrameRepositoryInterface;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Domain\Services\Evaluation\ConversationValueEvaluator;
use App\Domain\Services\PillarAssignment\PillarAssigner;
use App\Domain\Services\Summarization\SummaryGenerator;
use App\Domain\ValueObjects\Embedding;
use App\Infrastructure\LLM\EmbeddingGeneratorInterface;
use App\Models\ContextFrame;
use App\Models\Message;

class EvaluateConversationUseCase
{
    public function __construct(
        private ConversationValueEvaluator $evaluator,
        private SummaryGenerator $summaryGenerator,
        private EmbeddingGeneratorInterface $embeddingGenerator,
        private ContextFrameRepositoryInterface $frameRepository,
        private MessageRepositoryInterface $messageRepository,
        private PillarAssigner $pillarAssigner
    ) {}

    /**
     * @param array<Message> $messages
     */
    public function execute(int $userId, array $messages): ?ContextFrame
    {
        // 1. Evaluar valor
        $evaluation = $this->evaluator->evaluate($messages);
        
        if (!$evaluation->hasValue()) {
            return null;
        }

        // 2. Generar summary
        $summary = $this->summaryGenerator->generate($messages);

        // 3. Generar embedding del summary
        $embeddingArray = $this->embeddingGenerator->generate($summary->content());
        $embedding = new Embedding($embeddingArray);

        // 4. Crear frame
        $messagesData = array_map(fn($m) => [
            'id' => $m->id,
            'role' => $m->role,
            'content' => $m->content,
            'created_at' => $m->created_at?->toIso8601String(),
        ], $messages);

        $frame = $this->frameRepository->create([
            'user_id' => $userId,
            'status' => 'closed',
            'summary' => $summary->content(),
            'messages_json' => $messagesData,
            'embedding' => $embedding->toPostgresVectorString(),
            'value_score' => $evaluation->score(),
            'message_count' => count($messages),
        ]);

        // 5. Asignar mensajes al frame
        foreach ($messages as $index => $message) {
            $frame->messages()->attach($message->id, ['order' => $index]);
            $message->update(['context_frame_id' => $frame->id]);
        }

        // 6. Asignar pilares
        $this->pillarAssigner->assignToFrame($frame, $messages);

        return $frame;
    }
}
