<?php

namespace App\Domain\Services\Summarization;

use App\Domain\ValueObjects\Summary;
use App\Infrastructure\LLM\PromptServiceInterface;
use App\Models\Message;

class SummaryGenerator
{
    public function __construct(
        private PromptServiceInterface $promptService
    ) {}

    /**
     * @param array<Message> $messages
     */
    public function generate(array $messages): Summary
    {
        $conversationText = $this->formatMessagesForLLM($messages);

        $prompt = \App\Prompts\SummaryPrompt::getPrompt() . "\n\nConversación:\n{$conversationText}";

        $summaryText = $this->promptService->execute($prompt, $conversationText);

        return new Summary(
            content: trim($summaryText),
            languageStyle: 'first_person'
        );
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
