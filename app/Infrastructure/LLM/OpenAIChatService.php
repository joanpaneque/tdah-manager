<?php

namespace App\Infrastructure\LLM;

use OpenAI\Laravel\Facades\OpenAI;

class OpenAIChatService implements ChatServiceInterface
{
    public function __construct()
    {
        // OpenAI facade se configura automáticamente desde OPENAI_API_KEY
    }

    /**
     * @param array<array{role: string, content: string}> $messages
     */
    public function chat(array $messages, ?string $systemPrompt = null): string
    {
        try {
            $systemMessages = [];
            if ($systemPrompt) {
                $systemMessages[] = ['role' => 'system', 'content' => $systemPrompt];
            }

            $response = OpenAI::chat()->create([
                'model' => 'gpt-4o-mini',
                'messages' => array_merge($systemMessages, $messages),
            ]);

            return $response->choices[0]->message->content ?? '';
        } catch (\Exception $e) {
            \Log::error('Error in OpenAI chat', [
                'error' => $e->getMessage(),
                'messages_count' => count($messages),
            ]);
            throw $e;
        }
    }

    /**
     * @param array<array{role: string, content: string}> $messages
     * @param callable(string): void $callback
     */
    public function chatStream(array $messages, callable $callback, ?string $systemPrompt = null): void
    {
        $systemMessages = [];
        if ($systemPrompt) {
            $systemMessages[] = ['role' => 'system', 'content' => $systemPrompt];
        }

        $stream = OpenAI::chat()->createStreamed([
            'model' => 'gpt-4o-mini',
            'messages' => array_merge($systemMessages, $messages),
        ]);

        foreach ($stream as $response) {
            $delta = $response->choices[0]->delta->content ?? '';
            if ($delta) {
                $callback($delta);
            }
        }
    }
}
