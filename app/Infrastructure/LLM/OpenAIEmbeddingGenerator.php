<?php

namespace App\Infrastructure\LLM;

use LLPhant\Embeddings\EmbeddingGenerator\OpenAI\OpenAI3SmallEmbeddingGenerator;
use LLPhant\OpenAIConfig;

class OpenAIEmbeddingGenerator implements EmbeddingGeneratorInterface
{
    private OpenAI3SmallEmbeddingGenerator $generator;

    public function __construct()
    {
        $apiKey = config('services.openai.api_key') ?? env('OPENAI_API_KEY');
        
        if (!$apiKey) {
            throw new \RuntimeException('OPENAI_API_KEY is not configured. Please set it in your .env file.');
        }
        
        // OpenAIConfig lee automáticamente OPENAI_API_KEY y OPENAI_BASE_URL del entorno
        // pero podemos pasarlos explícitamente
        $config = new OpenAIConfig(
            apiKey: $apiKey,
            url: env('OPENAI_BASE_URL', 'https://api.openai.com/v1')
        );
        
        $this->generator = new OpenAI3SmallEmbeddingGenerator($config);
    }

    /**
     * @return array<int, float>
     */
    public function generate(string $text): array
    {
        try {
            return $this->generator->embedText($text);
        } catch (\Exception $e) {
            \Log::error('Error generating embedding', [
                'error' => $e->getMessage(),
                'text_length' => strlen($text),
            ]);
            throw $e;
        }
    }
}
