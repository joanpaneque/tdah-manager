<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class ContextFrame extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'summary',
        'messages_json',
        'value_score',
        'message_count',
        'embedding',
    ];

    protected function casts(): array
    {
        return [
            'messages_json' => 'array',
            'value_score' => 'float',
            'message_count' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): BelongsToMany
    {
        return $this->belongsToMany(Message::class, 'context_frame_message')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    public function pillars(): BelongsToMany
    {
        return $this->belongsToMany(Pillar::class, 'context_frame_pillar')
            ->withPivot('relevance_score')
            ->withTimestamps();
    }

    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', 'closed');
    }

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }
}
