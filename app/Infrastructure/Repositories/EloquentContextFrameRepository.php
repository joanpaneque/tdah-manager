<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Repositories\ContextFrameRepositoryInterface;
use App\Models\ContextFrame;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class EloquentContextFrameRepository implements ContextFrameRepositoryInterface
{
    public function create(array $data): ContextFrame
    {
        // Extraer embedding si existe (necesita tratamiento especial para PostgreSQL vector)
        $embedding = $data['embedding'] ?? null;
        unset($data['embedding']);

        $frame = ContextFrame::create($data);

        // Guardar embedding usando raw SQL para PostgreSQL vector
        if ($embedding) {
            // El embedding ya viene como string '[0.1, 0.2, ...]' desde Embedding ValueObject
            DB::statement(
                "UPDATE context_frames SET embedding = ?::vector WHERE id = ?",
                [$embedding, $frame->id]
            );
            $frame->refresh();
        }

        return $frame;
    }

    public function findBySimilarity(array $embedding, int $userId, int $limit = 5): Collection
    {
        try {
            $vectorString = '[' . implode(', ', $embedding) . ']';

            // Si no hay frames con embedding, retornar colección vacía
            return ContextFrame::query()
                ->where('user_id', $userId)
                ->where('status', 'closed')
                ->whereNotNull('embedding')
                ->orderByRaw("embedding <=> ?::vector", [$vectorString])
                ->limit($limit)
                ->get();
        } catch (\Exception $e) {
            \Log::error('Error in vector similarity search', [
                'error' => $e->getMessage(),
                'user_id' => $userId,
            ]);
            // Retornar colección vacía si hay error
            return new \Illuminate\Database\Eloquent\Collection();
        }
    }

    public function findByPillar(int $pillarId, int $userId): Collection
    {
        return ContextFrame::query()
            ->where('user_id', $userId)
            ->where('status', 'closed')
            ->whereHas('pillars', function ($query) use ($pillarId) {
                $query->where('pillars.id', $pillarId);
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findClosed(int $userId): Collection
    {
        return ContextFrame::query()
            ->where('user_id', $userId)
            ->where('status', 'closed')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findById(int $id): ?ContextFrame
    {
        return ContextFrame::find($id);
    }
}
