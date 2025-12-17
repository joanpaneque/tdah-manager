<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ConversationSession extends Model
{
    protected $fillable = [
        'user_id',
        'last_message_at',
        'messages_without_frame_count',
        'is_being_processed',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'messages_without_frame_count' => 'integer',
            'is_being_processed' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeInactive(Builder $query, int $minutes = 10): Builder
    {
        return $query->where('last_message_at', '<', Carbon::now()->subMinutes($minutes))
            ->where('messages_without_frame_count', '>', 0)
            ->where('is_being_processed', false);
    }

    public function incrementMessageCount(): void
    {
        $this->increment('messages_without_frame_count');
        $this->update(['last_message_at' => now()]);
    }

    public function resetMessageCount(): void
    {
        $this->update([
            'messages_without_frame_count' => 0,
            'is_being_processed' => false,
        ]);
    }

    public function recalculateMessageCount(): void
    {
        $unframedCount = \App\Models\Message::where('user_id', $this->user_id)
            ->whereNull('context_frame_id')
            ->count();
        
        $this->update([
            'messages_without_frame_count' => $unframedCount,
            'is_being_processed' => false,
        ]);
    }

    public function markAsProcessing(): void
    {
        $this->update(['is_being_processed' => true]);
    }

    public function markAsNotProcessing(): void
    {
        $this->update(['is_being_processed' => false]);
    }
}
