<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\ConversationSessionRepositoryInterface;
use App\Models\ConversationSession;
use Illuminate\Database\Eloquent\Collection;

class EloquentConversationSessionRepository implements ConversationSessionRepositoryInterface
{
    public function updateOrCreate(int $userId, array $attributes): ConversationSession
    {
        return ConversationSession::updateOrCreate(
            ['user_id' => $userId],
            $attributes
        );
    }

    public function findInactive(int $minutes = 10): Collection
    {
        return ConversationSession::inactive($minutes)->get();
    }

    public function markAsProcessing(int $userId): bool
    {
        $session = ConversationSession::where('user_id', $userId)->first();
        
        if ($session) {
            $session->markAsProcessing();
            return true;
        }

        return false;
    }

    public function markAsNotProcessing(int $userId): bool
    {
        $session = ConversationSession::where('user_id', $userId)->first();
        
        if ($session) {
            $session->markAsNotProcessing();
            return true;
        }

        return false;
    }

    public function findByUserId(int $userId): ?ConversationSession
    {
        return ConversationSession::where('user_id', $userId)->first();
    }
}
