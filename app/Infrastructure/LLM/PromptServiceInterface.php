<?php

namespace App\Infrastructure\LLM;

interface PromptServiceInterface
{
    public function execute(string $prompt, ?string $context = null): string;

    /**
     * @param array<string, mixed> $schema
     * @return array<string, mixed>
     */
    public function executeStructured(string $prompt, array $schema, ?string $context = null): array;
}
