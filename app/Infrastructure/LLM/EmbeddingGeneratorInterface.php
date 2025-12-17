<?php

namespace App\Infrastructure\LLM;

/**
 * @return array<int, float>
 */
interface EmbeddingGeneratorInterface
{
    /**
     * @return array<int, float>
     */
    public function generate(string $text): array;
}
