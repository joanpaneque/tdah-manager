<?php

namespace App\Infrastructure\LLM;

interface ChatServiceInterface
{
    /**
     * @param array<array{role: string, content: string}> $messages
     */
    public function chat(array $messages, ?string $systemPrompt = null): string;

    /**
     * @param array<array{role: string, content: string}> $messages
     * @param callable(string): void $callback
     */
    public function chatStream(array $messages, callable $callback, ?string $systemPrompt = null): void;
}
