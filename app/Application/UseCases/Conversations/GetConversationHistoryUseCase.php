<?php

namespace App\Application\UseCases\Conversations;

use App\Domain\Repositories\MessageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GetConversationHistoryUseCase
{
    public function __construct(
        private MessageRepositoryInterface $messageRepository
    ) {}

    /**
     * @return Collection<int, \App\Models\Message>
     */
    public function execute(int $userId, ?int $limit = null): Collection
    {
        $messages = $this->messageRepository->findByUserId($userId);

        if ($limit) {
            return $messages->take($limit);
        }

        return $messages;
    }
}
