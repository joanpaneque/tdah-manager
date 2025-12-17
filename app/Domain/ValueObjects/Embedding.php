<?php

namespace App\Domain\ValueObjects;

readonly class Embedding
{
    /**
     * @param array<int, float> $vector
     */
    public function __construct(
        private array $vector
    ) {
        if (empty($this->vector)) {
            throw new \InvalidArgumentException('Embedding vector cannot be empty');
        }
    }

    /**
     * @return array<int, float>
     */
    public function toArray(): array
    {
        return $this->vector;
    }

    /**
     * Convierte el embedding a formato PostgreSQL vector string
     */
    public function toPostgresVectorString(): string
    {
        return '[' . implode(', ', $this->vector) . ']';
    }

    public function dimension(): int
    {
        return count($this->vector);
    }
}
