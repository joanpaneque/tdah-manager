<?php

namespace App\Providers;

use App\Domain\Repositories\ContextFrameRepositoryInterface;
use App\Domain\Repositories\ConversationSessionRepositoryInterface;
use App\Domain\Repositories\MessageRepositoryInterface;
use App\Domain\Repositories\PillarRepositoryInterface;
use App\Infrastructure\LLM\ChatServiceInterface;
use App\Infrastructure\LLM\EmbeddingGeneratorInterface;
use App\Infrastructure\LLM\OpenAIChatService;
use App\Infrastructure\LLM\OpenAIEmbeddingGenerator;
use App\Infrastructure\LLM\OpenAIPromptService;
use App\Infrastructure\LLM\PromptServiceInterface;
use App\Infrastructure\Repositories\EloquentContextFrameRepository;
use App\Infrastructure\Repositories\EloquentConversationSessionRepository;
use App\Infrastructure\Repositories\EloquentMessageRepository;
use App\Infrastructure\Repositories\EloquentPillarRepository;
use App\Infrastructure\VectorSearch\PgVectorSearchService;
use App\Infrastructure\VectorSearch\VectorSearchInterface;
use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Repository bindings
        $this->app->bind(MessageRepositoryInterface::class, EloquentMessageRepository::class);
        $this->app->bind(ContextFrameRepositoryInterface::class, EloquentContextFrameRepository::class);
        $this->app->bind(PillarRepositoryInterface::class, EloquentPillarRepository::class);
        $this->app->bind(ConversationSessionRepositoryInterface::class, EloquentConversationSessionRepository::class);

        // LLM Service bindings
        $this->app->bind(EmbeddingGeneratorInterface::class, OpenAIEmbeddingGenerator::class);
        $this->app->bind(ChatServiceInterface::class, OpenAIChatService::class);
        $this->app->bind(PromptServiceInterface::class, OpenAIPromptService::class);

        // Vector Search binding
        $this->app->bind(VectorSearchInterface::class, PgVectorSearchService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
