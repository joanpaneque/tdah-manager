<?php

namespace App\Domain\Repositories;

use App\Models\Message;
use Illuminate\Database\Eloquent\Collection;

interface MessageRepositoryInterface
{
    public function save(Message $message): Message;

    /**
     * @return Collection<int, Message>
     */
    public function findByUserId(int $userId): Collection;

    /**
     * @return Collection<int, Message>
     */
    public function findUnframed(int $userId): Collection;

    public function findById(int $id): ?Message;
}
