<?php

namespace App\Infrastructure\LLM;

use OpenAI\Laravel\Facades\OpenAI;

class OpenAIPromptService implements PromptServiceInterface
{
    public function __construct()
    {
        // OpenAI facade se configura automáticamente desde OPENAI_API_KEY
    }

    public function execute(string $prompt, ?string $context = null): string
    {
        $messages = [];
        
        if ($context) {
            $messages[] = ['role' => 'system', 'content' => $context];
        }
        
        $messages[] = ['role' => 'user', 'content' => $prompt];

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => $messages,
        ]);

        return $response->choices[0]->message->content ?? '';
    }

    /**
     * @param array<string, mixed> $schema
     * @return array<string, mixed>
     */
    public function executeStructured(string $prompt, array $schema, ?string $context = null): array
    {
        $messages = [];
        
        if ($context) {
            $messages[] = ['role' => 'system', 'content' => $context];
        }
        
        $messages[] = ['role' => 'user', 'content' => $prompt];

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => $messages,
            'response_format' => [
                'type' => 'json_schema',
                'json_schema' => [
                    'name' => 'response',
                    'strict' => true,
                    'schema' => $schema,
                ],
            ],
        ]);

        $content = $response->choices[0]->message->content ?? '{}';
        $decoded = json_decode($content, true);

        return is_array($decoded) ? $decoded : [];
    }
}
