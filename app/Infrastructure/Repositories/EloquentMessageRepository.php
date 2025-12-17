<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\MessageRepositoryInterface;
use App\Models\Message;
use Illuminate\Database\Eloquent\Collection;

class EloquentMessageRepository implements MessageRepositoryInterface
{
    public function save(Message $message): Message
    {
        $message->save();

        return $message;
    }

    public function findByUserId(int $userId): Collection
    {
        return Message::where('user_id', $userId)
            ->orderBy('created_at')
            ->get();
    }

    public function findUnframed(int $userId): Collection
    {
        return Message::where('user_id', $userId)
            ->whereNull('context_frame_id')
            ->orderBy('created_at')
            ->get();
    }

    public function findById(int $id): ?Message
    {
        return Message::find($id);
    }
}
