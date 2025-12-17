<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Message extends Model
{
    protected $fillable = [
        'user_id',
        'role',
        'content',
        'context_frame_id',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contextFrame(): BelongsTo
    {
        return $this->belongsTo(ContextFrame::class);
    }

    public function contextFrames(): BelongsToMany
    {
        return $this->belongsToMany(ContextFrame::class, 'context_frame_message')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    public function isUnframed(): bool
    {
        return $this->context_frame_id === null;
    }
}
