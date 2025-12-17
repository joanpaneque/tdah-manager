<?php

namespace App\Domain\Repositories;

use App\Models\ConversationSession;
use Illuminate\Database\Eloquent\Collection;

interface ConversationSessionRepositoryInterface
{
    public function updateOrCreate(int $userId, array $attributes): ConversationSession;

    /**
     * @return Collection<int, ConversationSession>
     */
    public function findInactive(int $minutes = 10): Collection;

    public function markAsProcessing(int $userId): bool;

    public function markAsNotProcessing(int $userId): bool;

    public function findByUserId(int $userId): ?ConversationSession;
}
